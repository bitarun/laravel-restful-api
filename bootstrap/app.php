<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*'),
        );

        $exceptions->renderable(function (Throwable $throwable, Request $request): JsonResponse|null {

            // 404 - Route پیدا نشد
            if ($throwable instanceof NotFoundHttpException) {
                return response()->json([
                    'error' => 'The page you are looking for does not exist!'
                ], 404);
            }

            // 404 - Model پیدا نشد
            if ($throwable instanceof ModelNotFoundException) {
                return response()->json([
                    'error' => 'The requested resource was not found!'
                ], 404);
            }

            // 405 - متد HTTP اشتباه
            if ($throwable instanceof MethodNotAllowedHttpException) {
                return response()->json([
                    'error' => 'This HTTP method is not allowed for this route!'
                ], 405);
            }

            // 422 - خطای validation
            if ($throwable instanceof ValidationException) {
                return response()->json([

                    'error' => 'The given data was invalid!',
                    'messages' => $throwable->errors(),
                ], 422);
            }

            // 401 - احراز هویت نشده
            if ($throwable instanceof AuthenticationException) {
                return response()->json([
                    'error' => 'You are not authenticated. Please log in first!'
                ], 401);
            }

            // 403 - دسترسی ندارد
            if ($throwable instanceof AuthorizationException) {
                return response()->json([
                    'error' => 'You are not authorized to perform this action!'
                ], 403);
            }

            // 403 - Gate یا Policy رد کرده
            if ($throwable instanceof AccessDeniedHttpException) {
                return response()->json([
                    'error' => 'Access denied!'
                ], 403);
            }

            // 429 - درخواست بیش از حد
            if ($throwable instanceof ThrottleRequestsException) {
                return response()->json([
                    'error' => 'Too many requests. Please slow down and try again later!'
                ], 429);
            }

            // 400 - درخواست اشتباه
            if ($throwable instanceof BadRequestHttpException) {
                return response()->json([
                    'error' => 'Bad request. Please check your input and try again!'
                ], 400);
            }

            // 503 - سرور در دسترس نیست
            if ($throwable instanceof ServiceUnavailableHttpException) {
                return response()->json([
                    'error' => 'The service is temporarily unavailable. Please try again later!'
                ], 503);
            }

            // 500 - خطای کلی سرور
            return response()->json([
                'error' => 'An unexpected server error occurred. Please try again later!'
            ], 500);
        });

    })->create();
