<?php

namespace App\Http\Controllers;

use App\Exceptions\SystemHttpException;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\AuthForm;
use App\Http\Requests\RegisterForm;
use App\Modules\AuthModule;
use App\Modules\UserLogModule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private $interface;
    public function __construct()
    {
        $this->interface = new AuthModule();
    }
    public function login(AuthForm $request): JsonResponse
    {
        $data = $this->interface->login($request);
        UserLogModule::write('logging in', $data->id, $request->route()->getName());
        return ResponseHelper::json(200, $data, 'Logged in!');
    }

    public function register(RegisterForm $request): JsonResponse
    {
        $data = $this->interface->register($request);
        UserLogModule::write('user registration', $data->id, $request->route()->getName());
        return ResponseHelper::json(201, $data, 'Registration successful!');
    }
    public function logout(Request $request): JsonResponse
    {
        UserLogModule::write('logging out', auth()->id(), $request->route()->getName());
        $this->interface->logout();
        return ResponseHelper::json(200, null, 'Logged out!');
    }
    public function check(Request $request): JsonResponse
    {
        $auth_id = $this->interface->check($request->bearerToken());
        UserLogModule::write('refresh token', $auth_id, $request->route()->getName());
        return ResponseHelper::json(200, null, 'The provided token is valid!');
    }
    public function updateSettings(Request $request): void
    {
        $user = auth()->user();
        $user->update([
            'settings' => $request->settings
        ]);
    }
}
