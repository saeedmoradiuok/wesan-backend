<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\AuthenticationRequest;
use App\Http\Requests\Api\V1\VerificationRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Responses\ApiResponse;
use App\Services\AuthService;
use App\Services\UserService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
        protected UserService $userService
    ) {}

    public function authentication(AuthenticationRequest $request)
    {
        $mobile = $request->validated('mobile');
        $result = $this->authService->authentication($mobile);
        if (!$result['authenticated']) return ApiResponse::error($result['message']);
        return ApiResponse::success($result['message']);
    }

    public function verification(VerificationRequest $request)
    {
        $mobile = $request->validated('mobile');
        $code =  $request->validated('code');
        $result = $this->authService->verification($mobile, $code);
        if (!$result['verified']) return ApiResponse::error($result['message']);
        $user = $result['user'];
        $accessToken = $this->userService->generateAccessToken($user);
        return ApiResponse::success($result['message'], [
            'accessToken' => $accessToken,
            'user' => new UserResource($user),
        ]);
    }

    public function logout(Request $request)
    {
        $this->userService->logoutUser($request->user());
        return ApiResponse::success('you logged out');
    }
}
