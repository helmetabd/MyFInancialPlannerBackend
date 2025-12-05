<?php 

namespace App\Interfaces;
use App\Http\Requests\UserPermissionForm;

interface UserPermissionModuleInterface
{
    public function edit($user_id): object;
    public function update(UserPermissionForm $request, $id): void;
    public function fix($user_id): void;
}