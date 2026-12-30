<?php

use App\Http\Responses\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 401 - Authentication
        $exceptions->render(function (
            AuthenticationException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    'احراز هویت انجام نشد. توکن معتبر نیست یا ارسال نشده است.',
                    401
                );
            }
        });
        // 403 - Authorization
        $exceptions->render(function (
            AuthorizationException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    'شما اجازه دسترسی به این منبع را ندارید.',
                    403
                );
            }
        });

        // 422 - Validation
        $exceptions->render(function (
            ValidationException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                $errors = $e->errors();

                return ApiResponse::error(
                    collect($errors)->flatten()->first()
                        ?? 'اطلاعات واردشده معتبر نیست.',
                    422,
                    $errors
                );
            }
        });

        // 404 - Model Not Found
        $exceptions->render(function (
            ModelNotFoundException $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    'اطلاعات موردنظر پیدا نشد.',
                    404
                );
            }
        });
        // سایر HTTP Exceptionها
        $exceptions->render(function (
            HttpExceptionInterface $e,
            Request $request
        ) {
            if ($request->is('api/*')) {
                $code = $e->getStatusCode();

                $message = match ($code) {
                    404 => 'مسیر یا منبع موردنظر پیدا نشد.',
                    405 => 'متد درخواست مجاز نیست.',
                    419 => 'درخواست منقضی شده است.',
                    429 => 'تعداد درخواست‌های شما بیش از حد مجاز است.',
                    503 => 'سرویس موقتاً در دسترس نیست.',
                    default => $code >= 500
                        ? 'خطای داخلی سرور رخ داده است.'
                        : 'درخواست شما قابل پردازش نیست.',
                };

                return ApiResponse::error($message, $code);
            }
        });
    })->create();
