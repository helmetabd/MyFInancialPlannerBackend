<?php

namespace App\Interfaces;

use App\Http\Requests\AuthForm;
use App\Http\Resources\Module\AuthableResource;

interface AuthModuleInterface
{
    public function login(AuthForm $request): AuthableResource;
    public function logout(): void;
    public function check(string $bearerToken): int;
    public function updateSettings(object $request): void;
}
