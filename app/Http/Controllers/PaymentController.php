<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{    
    public function paymentpage(){
        return view('payment');
    }

    public function createTransaction(Request $request)
    {
        $price = $request->input('price'); 

        if (!$price || !is_numeric($price) || $price <= 0) {
            return back()->withErrors(['error' => 'Please enter a valid amount greater than zero.']);
        }

        $response = Http::post(config('app.SEAMLESS_API_BASE') . '/en/purchase/create-transaction', [
            'merchant_key' => config('app.SEAMLESS_MERCHANT_KEY'),
            'invoice' => [
                'items' => [
                    [
                        'name' => 'Deposit',
                        'price' => $price,
                        'description' => 'deposit',
                        'qty' => 1
                    ]
                ],
                'invoice_id' => uniqid(),
                'invoice_description' => 'Deposit',
                'total' => $price
            ],
            'currency_code' => 'INR',
            'ip' => $request->ip(),
            'domain' => parse_url(env('APP_URL'), PHP_URL_HOST),
            'user_id' => 'demoUser',
            'last_three_transactions' => [
                ['amount' => 100, 'utr' => 'UTR1234567890'],
                ['amount' => 99, 'utr' => 'UTR1234567891'],
                ['amount' => 98, 'utr' => 'UTR1234567892']
            ]
            ]);        
        
        // return $response->json();
        if ($response->successful() && $response[0]['status']) {
            $token = $response[0]['data']['token'];
            return redirect("/transaction/$token");
        }

        return back()->withErrors(['error' => $response['error_message'] ?? 'Unable to create transaction — please try again.']);
    }


     public function showTransaction($token)
    {
        // Get UPI details
        $upiResponse = Http::post(config('app.SEAMLESS_API_BASE') . '/en/purchase/get-deposit-details', [
            'merchant_key' => config('app.SEAMLESS_MERCHANT_KEY'),
            'token' => $token,
            'type' => 'upi'
        ]);

        // Validate status
        $statusResponse = Http::post(config('app.SEAMLESS_API_BASE') . '/api/v1/validate-transaction', [
            'merchant_key' => config('app.SEAMLESS_MERCHANT_KEY'),
            'token' => $token,
        ]);

        // return $statusResponse->json();

        if ($upiResponse->successful() && $statusResponse->successful() && $upiResponse[0]['status']) {
            return view('paymentStatus', [
                'token' => $token,
                'qr' => $upiResponse[0]['data']['qr'],
                'upi_link' => $upiResponse[0]['data']['link'],
                'amount' => $upiResponse[0]['data']['amount'],
                'status' => $statusResponse['transaction_status'] ? $statusResponse['transaction_status'] : 'Pending',
            ]);
        }

        return back()->withErrors(['error' => 'Failed to retrieve transaction details.']);
    }

    public function checkStatus($token)
    {
        $statusResponse = Http::post(config('app.SEAMLESS_API_BASE') . '/api/v1/validate-transaction', [
            'merchant_key' => config('app.SEAMLESS_MERCHANT_KEY'),
            'token' => $token,
        ]);

        if ($statusResponse->successful()) {
            return response()->json([
                'status' => $statusResponse['transaction_status'] ? $statusResponse['transaction_status']: 'Pending',
                'message' => $statusResponse['success_message']
            ]);
        }

        return response()->json(['status' => 'Error', 'message' => 'Failed to fetch status'], 400);
    }
}
