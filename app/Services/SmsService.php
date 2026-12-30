<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SmsService
{
    public function sendSms(string $mobile, string $code): bool
    {
        try {
            // Normalize Iranian mobile number
            $mobile = $this->normalizeMobile($mobile);

            if (!$mobile) {
                Log::warning('Invalid mobile number for SMS.');
                return false;
            }

            $url = rtrim(config('services.ippanel.url'), '/');

            $response = Http::acceptJson()
                ->withHeaders([
                    'Authorization' => config('services.ippanel.token'),
                ])
                ->timeout(15)
                ->post($url . '/send', [
                    'sending_type' => 'pattern',

                    'from_number' => config('services.ippanel.sender'),

                    'code' => config('services.ippanel.pattern_code'),

                    'recipients' => [
                        $mobile,
                    ],

                    'params' => [
                        'verification-code' => $code,
                    ],
                ]);

            $result = $response->json();

            if (
                $response->successful() &&
                ($result['meta']['status'] ?? false) === true
            ) {
                return true;
            }

            Log::warning('IPPanel SMS sending failed.', [
                'status' => $response->status(),
                'message' => $result['meta']['message'] ?? 'Unknown error',
                'message_code' => $result['meta']['message_code'] ?? null,
            ]);

            return false;
        } catch (Throwable $e) {

            report($e);

            return false;
        }
    }

    private function normalizeMobile(string $mobile): ?string
    {
        $mobile = preg_replace('/[\s\-\(\)]/', '', $mobile);

        if (str_starts_with($mobile, '0098')) {
            $mobile = '+98' . substr($mobile, 4);
        } elseif (str_starts_with($mobile, '98')) {
            $mobile = '+' . $mobile;
        } elseif (str_starts_with($mobile, '09')) {
            $mobile = '+98' . substr($mobile, 1);
        }

        return preg_match('/^\+989\d{9}$/', $mobile)
            ? $mobile
            : null;
    }
}
