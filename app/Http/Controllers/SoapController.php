<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
// use Artisaninweb\SoapWrapper\Facades\SoapWrapper;
// use Artisaninweb\SoapWrapper\SoapWrapper;

class SoapController extends Controller
{
    private $soapWrapper;

    // public function __construct(SoapWrapper $soapWrapper)
    // {
    //     $this->soapWrapper = $soapWrapper;
    // }

    public function callSoapApi(Request $request)
    {
        // echo "Hi";die;
        // $this->soapWrapper->add('example', function ($service) {
        //     $service
        //         ->wsdl(config('soap.wsdl'))
        //         ->trace(config('soap.options.trace'))
        //         ->cache(WSDL_CACHE_NONE);
        // });

        // // Make a SOAP request
        // $response = $this->soapWrapper->call('example.YourSoapFunction', [
        //     'param1' => 'value1',
        //     'param2' => 'value2',
        // ]);

        // // Process the response
        // return $response;

        
        // Define the SOAP API URL
        $soapApiUrl = 'https://cip.attuswebsolutions.com';

        $soapRequestXml = <<<XML
        <?xml version="1.0" encoding="utf-8"?>
            <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
                <ATTUSTECHCIPREQUEST clienthost="http://cip.attuswebsolutions.com/">
                    <!-- platform="example-platform" -->
                    <REQUEST requesttype="0" userid="Admin" userpassword="Password12" holdingcompany="The System Laboratory">
                        <CLIENTDATA>
                            <INDIVIDUAL>
                                <CONTACTINFO>
                                    <NAME firstname="Oren" lastname="Raphael"></NAME>
                                    <EMAIL work="o@thesystemlab.org"></EMAIL>
                                </CONTACTINFO>
                                <IDINFO>
                                    <TAXID ssn="999-99-9999"></TAXID>
                                </IDINFO>
                                <OTHERINFO>
                                    <CIPSTATUS existingcustomer="0"></CIPSTATUS>
                                </OTHERINFO>
                            </INDIVIDUAL>
                        </CLIENTDATA>
                    </REQUEST>
                </ATTUSTECHCIPREQUEST>
            </soap:Envelope>
        XML;

        $response = Http::withHeaders([
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'Level1CustomerVerifications',
        ])->post($soapApiUrl, [
            'body' => $soapRequestXml,
        ]);

        $responseBody = $response->getBody()->getContents();

        // Process the SOAP response as needed
        echo $responseBody;
        die;

        if ($response->successful()) {
            $soapResponseXml = $response->body();
            echo "<pre>";
            print_r($soapResponseXml);die;
            return response()->json(['response' => $response->status()]);
        } else {
            return response()->json(['error' => 'SOAP API request failed'], 500);
        }
    
        
        /*
        $xmlRequest = '<?xml version="1.0" encoding="UTF-8"?>
        <VerificationRequest>
            <CustomerInformation>
                <FirstName>John</FirstName>
                <LastName>Doe</LastName>
                <DateOfBirth>1990-05-15</DateOfBirth>
                <DocumentType>Passport</DocumentType>
                <DocumentNumber>123456789</DocumentNumber>
                <!-- Additional customer information and document details -->
            </CustomerInformation>
        </VerificationRequest>';

        SoapWrapper::service('doc-verification-service', function ($service) use ($xmlRequest) {
            try {
                $response = $service->call('VerifyDocument', [$xmlRequest]);
        
                // Check for success indicators in the response
                if ($response->isSuccessful()) {
                    // The SOAP request was successful, process the response data
                    $responseData = $response->getData(); // Adjust this based on the actual response structure
                    // Return a success response to the user or further process the data
                } else {
                    // The SOAP request was not successful, handle the error
                    $error = $response->getErrorMessage(); // Extract the error message
                    // Log the error and return an error response to the user
                    Log::error('SOAP Error: ' . $error);
                    // Return an error response to the user
                }
            } catch (\Exception $e) {
                // Handle SOAP call exceptions
                Log::error('SOAP Error: ' . $e->getMessage());
                // Return an error response to the user
            }
        });
        */   
    }
}
