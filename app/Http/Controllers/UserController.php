<?php

namespace App\Http\Controllers;

use App\Helpers\EditResponseHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserForm;
use App\Http\Requests\UserPermissionForm;
use App\Http\Requests\UserUpdateForm;
use App\Http\Resources\UserResource;
use App\Modules\UserModule;
use App\Modules\UserPermissionModule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Requests\UserPasswordForm;
use App\Http\Requests\UserAvatarForm;

class UserController extends Controller
{
    public function __construct(private UserModule $interface)
    {

    }
    public function index(Request $request): AnonymousResourceCollection
    {
        return $this->interface->index($request);
    }
    public function create(): array
    {
        return $this->interface->create();
    }
    public function store(UserForm $request): JsonResponse
    {
        $this->interface->store($request);
        return ResponseHelper::json(200, null, 'User has been created!');
    }
    public function show($id): UserResource
    {
        return $this->interface->show($id);
    }
    public function edit($id): JsonResponse
    {
        $data = $this->interface->edit($id);
        return EditResponseHelper::json(200, $data->data, $data->params);
    }
    public function update(UserUpdateForm $request, $id): JsonResponse
    {
        $this->interface->update($request, $id);
        return ResponseHelper::json(200, null, 'User has been updated!');
    }

    public function updatePassword(UserPasswordForm $request, $id): JsonResponse
    {
        $this->interface->updatePassword($request, $id);
        return ResponseHelper::json(200, null, 'User password has been updated!');
    }

    public function uploadAvatar(UserAvatarForm $request, $id): JsonResponse
    {
        $path = $this->interface->uploadAvatar($request, $id);
        return ResponseHelper::json(200, ['avatar' => $path], 'Avatar uploaded');
    }
    public function editPermissions($user_id, UserPermissionModule $interface)
    {
        $data = $interface->edit($user_id);
        return EditResponseHelper::json(200, $data->data, $data->params);
    }
    public function updatePermissions(UserPermissionForm $request, $user_id, UserPermissionModule $interface)
    {
        $interface->update($request, $user_id);
        return ResponseHelper::json(200, null, 'User permissions has been updated!');
    }
    public function fixPermissions($user_id, UserPermissionModule $interface){
        $interface->fix($user_id);
        return ResponseHelper::json(200, null, 'User permissions has been fixed!');
    }
}
