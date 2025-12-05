<?php

namespace App\Http\Resources\Module;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'token' => 'Bearer ' . $this->createToken('auth_token', ['*'], now()->addWeek())->plainTextToken,
            'user' => [
                'id' => $this->id,
                'avatar' => $this->avatar,
                'name' => $this->name,
                'nickname' => $this->nickname,
                'status' => $this->status,
                'last_login' => $this->last_login,
                'settings' => $this->settings,
            ],
            'role' => $this->role,
            'permissions' => $this->getPermissions(),
        ];
    }
}