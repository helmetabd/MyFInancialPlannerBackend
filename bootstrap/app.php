<?php

use App\Http\Middleware\ApiClientMiddleware;
use App\Http\Middleware\SettingsModuleMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::namespace('App')->prefix('app')->name('app.')->group(base_path('routes/app.php'));
            Route::namespace('Test')->prefix('test')->name('test.')->group(base_path('routes/test.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'api-client' => ApiClientMiddleware::class,
            'settings-middleware' => SettingsModuleMiddleware::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, $request) {
            $data = [
                'message' => $e->getMessage(),
            ];
            return response()->json($data, 401, ['Access-Control-Allow-Origin' => '*']);
        });
        $exceptions->render(function (UniqueConstraintViolationException $e, $request) {
            $data = [
                'errors' => $e->getPrevious()->getMessage(),
                'message' => 'Duplicate Entry!'
            ];
            $headers = env('APP_ENV') === 'local'
                ? []
                : ['Access-Control-Allow-Origin' => '*'];
            return response()->json($data, 409, $headers);
        });
        $exceptions->render(function (HttpException $e, $request) {
            if (env('APP_ENV') !== 'local') {
                $e->setHeaders(['Access-Control-Allow-Origin' => '*']);
            }
        });
        $exceptions->render(function (ValidationException $e, $request) {
            $data = [
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ];
            return response()->json($data, 422, ['Access-Control-Allow-Origin' => '*']);
        });
    })->create();
