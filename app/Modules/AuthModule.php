<?php

namespace App\Modules;
use App\Helpers\SettingsHelper;
use App\Http\Requests\AuthForm;
use App\Http\Requests\RegisterForm;
use App\Http\Resources\Module\AuthableResource;
use App\Interfaces\AuthModuleInterface;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthModule implements AuthModuleInterface
{
    private function maintenance(User|null $user): bool
    {
        $maintenance = (bool) SettingsHelper::get_setting_value('maintenance_mode');
        $maintainer = SettingsHelper::get_setting_value('maintainer');

        if ($maintenance) {
            if (!is_null($user)) {
                if ($user->role_id == 1 || in_array($user->id, $maintainer)) {
                    return false;
                }
            }
            abort(503, 'The site is currently under maintenance! Please try again later...');
        }
        return false;
    }
    public function login(AuthForm $request): AuthableResource
    {
        $user = User::with('role', 'permissions')->where('email', $request->email)->first();
        $this->maintenance($user);
        if (is_null($user) || !password_verify($request->password, $user->password)) {
            abort(401, 'Invalid email or password!');
        }
        $user->last_login = now('Asia/Jakarta');
        $user->save();
        return AuthableResource::make($user);
    }

    public function register(RegisterForm $request): AuthableResource
    {
        // Check if registration is allowed
        $maintenance = (bool) SettingsHelper::get_setting_value('maintenance_mode');
        if ($maintenance) {
            abort(503, 'Registration is currently unavailable due to maintenance!');
        }

        // Create new user with default role (role_id = 2 for regular users)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone ?? null,
            'nickname' => $request->nickname ?? null,
            'role_id' => 3, // Default role for registered users
            'status' => 1, // Active status
            'settings' => json_encode([]),
            'last_login' => now('Asia/Jakarta'),
        ]);

        // Load relationships
        $user->load('role', 'permissions');

        // Fix user privileges
        $permissionInterface = new UserPermissionModule();
        $permissionInterface->fix($user->id);

        // Reload user with updated permissions
        $user->refresh();
        $user->load('role', 'permissions');

        return AuthableResource::make($user);
    }
    public function logout(): void
    {
        Auth::user()->currentAccessToken()->delete();
    }
    public function check(string $bearerToken): int
    {
        [$id, $request_token] = explode('|', $bearerToken, 2);
        $token = PersonalAccessToken::with([
            'tokenable' => function ($query) {
                $query->select('id');
            }
        ])->findOrFail($id);
        if (!hash_equals($token->token, hash('sha256', $request_token))) {
            abort(401, 'Invalid Token!');
        }
        if (now()->gt($token->expires_at)) {
            abort(401, 'Token expired!');
        }
        return $token->tokenable->id;
    }
    public function updateSettings(object $request): void
    {
        $user = auth()->user();
        $user->update([
            'settings' => $request->settings
        ]);
        $user->save();
    }
}