<?php

namespace App\Services;

class CyberSourceClient
{
    private string $merchantId;
    private string $keyId;
    private string $secret; // base64 shared secret
    private string $host;

    public function __construct()
    {
        $this->merchantId = env('CYBS_MERCHANT_ID');
        $this->keyId      = env('CYBS_KEY_ID');
        $this->secret     = env('CYBS_SHARED_SECRET');
        $env = strtolower(env('CYBS_ENV', 'sandbox'));
        $this->host = match ($env) {
            'production'    => 'api.cybersource.com',
            'production_in' => 'api.in.cybersource.com',
            default         => 'apitest.cybersource.com',
        };
    }

   public function sale(array $params): array
{
    $path = '/pts/v2/payments';               // keep this EXACT in both URL and signing string
    $url  = "https://{$this->host}{$path}";

    // Build the body exactly like the doc example
    $payload = [
        'clientReferenceInformation' => ['code' => $params['reference'] ?? 'TC50171_3'],
        'paymentInformation' => [
            'card' => [
                'number'          => $params['card']['number'],
                'expirationMonth' => str_pad($params['card']['expMonth'], 2, '0', STR_PAD_LEFT),
                'expirationYear'  => (string)$params['card']['expYear'],
            ],
        ],
        'orderInformation' => [
            'amountDetails' => [
                'totalAmount' => number_format((float)$params['amount'], 2, '.', ''),
                'currency'    => strtoupper($params['currency'] ?? 'USD'),
            ],
            'billTo' => array_filter([
                'firstName'          => $params['billTo']['firstName'] ?? 'John',
                'lastName'           => $params['billTo']['lastName']  ?? 'Doe',
                'address1'           => $params['billTo']['address1']  ?? '1 Market St',
                'locality'           => $params['billTo']['locality']  ?? 'san francisco',
                'administrativeArea' => $params['billTo']['administrativeArea'] ?? 'CA',
                'postalCode'         => $params['billTo']['postalCode'] ?? '94105',
                'country'            => $params['billTo']['country'] ?? 'US',
                'email'              => $params['billTo']['email'] ?? 'test@cybs.com',
                'phoneNumber'        => $params['billTo']['phoneNumber'] ?? '4158880000',
            ], fn($v) => $v !== null && $v !== ''),
        ],
        'merchantInformation' => [
            'merchantDescriptor' => [
                'name' => 'TEST STORE'
            ],
            'merchantCategoryCode' => '5969',       // Direct Marketing, for test
            'usdOutletId'          => '1234567890', // Dummy test value
            'usdTerminalId'        => '123',        // Dummy test value
        ]
    ];

    $body = json_encode($payload, JSON_UNESCAPED_SLASHES);
    // echo $body;
    // die;

    // === HTTP Signature per docs ===
    $vcd    = gmdate('D, d M Y H:i:s') . ' GMT';                // v-c-date
    $digest = 'SHA-256=' . base64_encode(hash('sha256', $body, true));

    // IMPORTANT: no parentheses; use 'request-target' and lowercase method
    $headersList   = 'host v-c-date request-target digest v-c-merchant-id';
    $signingString = implode("\n", [
        "host: {$this->host}",
        "v-c-date: {$vcd}",
        "request-target: post {$path}",
        "digest: {$digest}",
        "v-c-merchant-id: {$this->merchantId}",
    ]);

    $secret = base64_decode($this->secret, true);
    if ($secret === false) { $secret = $this->secret; }
    $signature = base64_encode(hash_hmac('sha256', $signingString, $secret, true));

    $signatureHeader = sprintf(
        'keyid="%s", algorithm="HmacSHA256", headers="%s", signature="%s"',
        $this->keyId, $headersList, $signature
    );

    $xRequestId = bin2hex(random_bytes(16));
    $headers = [
        'Content-Type: application/json',
        "Host: {$this->host}",
        "v-c-date: {$vcd}",                 // use v-c-date instead of Date
        "v-c-merchant-id: {$this->merchantId}",
        "Digest: {$digest}",
        "Signature: {$signatureHeader}",
        "X-Request-ID: {$xRequestId}",     // idempotency (not signed)
        "Expect:", "Connection: close",
    ];

    // Send
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    $raw   = curl_exec($ch);
    $hsz   = curl_getinfo($ch, CURLINFO_HEADER_SIZE) ?: 0;
    $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 0;
    $err   = curl_errno($ch) ? 'cURL error '.curl_errno($ch).': '.curl_error($ch) : null;
    curl_close($ch);

    $respHeaders = substr($raw ?: '', 0, $hsz);
    $respBody    = substr($raw ?: '', $hsz);
    $json        = json_decode($respBody, true);

    // Pull trace IDs for support
    preg_match('/^v-c-correlation-id:\s*(.+)$/im', $respHeaders, $m1);
    preg_match('/^x-requestid:\s*(.+)$/im',       $respHeaders, $m2);

    return [
        'ok'          => $code >= 200 && $code < 300,
        'http'        => $code,
        'headers'     => $respHeaders,
        'response'    => $json ?? $respBody,
        'requestId'   => $json['id'] ?? ($m2[1] ?? null),
        'correlation' => trim($m1[1] ?? ''),
        'xRequestId'  => $xRequestId,
        'sent'        => $payload,  // for quick diff while testing
        'signing'     => $signingString, // remove in prod
        'error'       => $err,
    ];
}


// helpers (put inside the class)
private function curlPost(string $url, array $headers, string $body): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_TIMEOUT        => 45,
    ]);
    $raw   = curl_exec($ch);
    $errno = curl_errno($ch);
    $err   = $errno ? "cURL error {$errno}: ".curl_error($ch) : null;
    $hsz   = curl_getinfo($ch, CURLINFO_HEADER_SIZE) ?: 0;
    $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 0;
    curl_close($ch);

    $respHeaders = substr($raw ?: '', 0, $hsz);
    $respBody    = substr($raw ?: '', $hsz);
    return [$code, $respHeaders, $respBody, $err];
}

private function headerValue(string $headers, string $name): ?string
{
    if (preg_match('/^'.preg_quote($name, '/').':\s*(.+)$/im', $headers, $m)) {
        return trim($m[1]);
    }
    return null;
}

}
