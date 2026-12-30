<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Facades\DB;

class AuthService
{
    public function __construct(
        protected UserService $userService,
        protected SmsService $smsService
    ) {}

    public function authentication(string $mobile): array
    {
        $isUserBanned = $this->userService->isUserBanned($mobile);
        if ($isUserBanned) return ['authenticated' => false, 'message' => 'mobile number is banned'];
        $code = random_int(1000, 9999);
        $otpCode = OtpCode::updateOrCreate(
            ['mobile' => $mobile],
            [
                'code' => $code,
                'expire_at' => now()->addMinutes(2),
                'used_at' => null,
            ]
        );

        $sendSms = $this->smsService->sendSms($mobile, $code);

        if (!$sendSms) {
            OtpCode::where('id', $otpCode->id)->where('code', $code)->delete();
            return ['authenticated' => false, 'message' => 'send sms failed'];
        }

        return ['authenticated' => true, 'message' => 'sms sent successfully'];
    }

    public function verification(string $mobile, string $code): array
    {
        return DB::transaction(function () use ($mobile, $code) {

            $otpCode = OtpCode::where('mobile', $mobile)
                ->lockForUpdate()
                ->first();

            if (!$otpCode || (string) $otpCode->code !== $code) {
                return ['verified' => false, 'message' => 'code is wrong'];
            }

            if ($otpCode->used_at !== null) {
                return ['verified' => false, 'message' => 'code already used'];
            }

            if ($otpCode->expire_at->isPast()) {
                return ['verified' => false, 'message' => 'code expired'];
            }

            $user = $this->userService->saveUserLogin($mobile);

            if (!$user) return ['verified' => false, 'message' => 'mobile number is banned'];

            $otpCode->used_at = now();
            $otpCode->save();

            return [
                'verified' => true,
                'message' => 'you verified',
                'user' => $user,
            ];
        });
    }
}
