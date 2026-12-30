<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class IppanelService
{
    public function getCredit(): array
    {
        $url = config('services.ippanel.url');
        $token = config('services.ippanel.token');

        if (empty($url) || empty($token)) {
            throw new RuntimeException('تنظیمات پنل پیامکی کامل نیست.');
        }

        $response = Http::acceptJson()
            ->withHeaders([
                'Authorization' => $token,
            ])
            ->timeout(15)
            ->get(rtrim($url, '/') . '/payment/credit/mine');

        $response->throw();

        $result = $response->json();

        if (($result['meta']['status'] ?? false) !== true) {
            throw new RuntimeException(
                $result['meta']['message'] ?? 'خطا در دریافت اعتبار پنل پیامکی.'
            );
        }

        if (!isset($result['data']['credit'])) {
            throw new RuntimeException('اطلاعات اعتبار در پاسخ API وجود ندارد.');
        }

        return $result['data'];
    }
}