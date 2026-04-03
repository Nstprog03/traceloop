<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CyberSourceClient;

class PaymentController extends Controller
{
    public function create()
    {
        return view('payments.transaction');
    }

    public function store(Request $request, CyberSourceClient $cybs)
    {
        $validated = $request->validate([
            'amount' => ['required','numeric','min:0.5'],
            'currency' => ['required','string','size:3'],

            'card_number' => ['required','string','min:13','max:19'],
            'exp_month'   => ['required','digits:2'],
            'exp_year'    => ['required','digits:4'],
            'cvv'         => ['nullable','digits_between:3,4'],

            'first_name'  => ['required','string','max:80'],
            'last_name'   => ['required','string','max:80'],
            'address1'    => ['required','string','max:120'],
            'locality'    => ['required','string','max:80'],
            'administrativeArea' => ['required','string','max:80'],
            'postalCode'  => ['required','string','max:20'],
            'country'     => ['required','string','size:2'],
            'email'       => ['required','email','max:120'],
        ]);

        // Build payload for CyberSourceClient
        $payload = [
            'reference' => 'WEB-' . now()->format('YmdHis'),
            'amount'    => $validated['amount'],
            'currency'  => strtoupper($validated['currency']),
            'card'      => [
                'number'   => preg_replace('/\s+/', '', $validated['card_number']),
                'expMonth' => $validated['exp_month'],
                'expYear'  => $validated['exp_year'],
                'cvv'      => $validated['cvv'] ?? null,
            ],
            'billTo' => [
                'firstName'          => $validated['first_name'],
                'lastName'           => $validated['last_name'],
                'address1'           => $validated['address1'],
                'locality'           => $validated['locality'],
                'administrativeArea' => $validated['administrativeArea'],
                'postalCode'         => $validated['postalCode'],
                'country'            => strtoupper($validated['country']),
                'email'              => $validated['email'],
            ],
        ];
        $payload['merchantInformation'] = [
            'merchantDescriptor' => [
                'name' => 'TEST STORE'
            ],
            'merchantCategoryCode' => '5969',
            'usdTerminalId'        => '123',
            'usdOutletId'          => '1234567890',
        ];
        // print_r($payload); // Debugging line, can be removed later
        // die;

        // Call the service
        $result = $cybs->sale($payload);
        print_r($result); // Debugging line, can be removed later
        die;
        // Don’t flash card fields back to session
        return back()
            ->withInput($request->except(['card_number','cvv']))
            ->with('cybs_result', $result);
    }
}
