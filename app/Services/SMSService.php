<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SMSService
{
    public function send($to, $message)
    {
        try {
            $api_token = env('SPARROW_SMS_TOKEN');
            $from = env('SPARROW_SMS_FROM', 'TheAlert');

            // Check API token
            if (empty($api_token)) {
                Log::error('Sparrow SMS: API token is missing.');

                return [
                    'success' => false,
                    'message' => 'SMS API token is missing. Check your .env file.'
                ];
            }

            // Send SMS request
            $response = Http::timeout(30)->get(
                'https://api.sparrowsms.com/v2/sms/',
                [
                    'token' => $api_token,
                    'from' => $from,
                    'to' => $to,
                    'text' => $message
                ]
            );

            $data = $response->json();

            // Log actual API response for debugging
            Log::info('Sparrow SMS API Response', [
                'http_status' => $response->status(),
                'response_body' => $response->body()
            ]);

            if (
                $response->successful() &&
                isset($data['response_code']) &&
                (string) $data['response_code'] === '200'
            ) {
                return [
                    'success' => true,
                    'data' => $data
                ];
            }

            Log::error('Sparrow SMS API failed', [
                'http_status' => $response->status(),
                'response_body' => $response->body()
            ]);

            return [
                'success' => false,
                'message' => 'Sparrow SMS API failed. Check Laravel log for details.'
            ];

        } catch (\Exception $e) {

            Log::error('SMSService exception', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
