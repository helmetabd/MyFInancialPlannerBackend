<?php

namespace App\Modules;
use App\Http\Requests\UserPermissionForm;
use App\Http\Resources\Module\ModuleResource;
use App\Http\Resources\UserResource;
use App\Interfaces\UserPermissionModuleInterface;
use App\Models\Module;
use App\Models\Permission;
use App\Models\User;
use DB;

class UserPermissionModule implements UserPermissionModuleInterface
{
    public function edit($user_id): object
    {
        try {
            $user = UserResource::make(User::with('permissions.module.parent.parent')->findOrFail($user_id));
            $modules = ModuleResource::collection(Module::with('parent')->whereHas('childs')->get());
            $params = ['modules' => $modules];
        } catch (\Throwable $exception) {
            throw $exception;
        }
        return (object) ['data' => $user, 'params' => $params];
    }
    public function update(UserPermissionForm $request, $id): void
    {
        DB::transaction(function () use ($request, $id) {
            try {
                $user = User::findOrFail($id);
                $modules = collect($request->permissions)->map(fn($e) => $e["id"]);
                $requestPermissions = $request->permissions;
                $user->modules()->sync($modules);
                $permissions = Permission::with('module')->where('user_id', $user->id)->get();
                foreach ($requestPermissions as $permit) {
                    $privilege = $permissions->where('module_id', $permit["id"])->first();
                    if (isset($permit["create"])) {
                        $privilege->create = $permit["create"] == true ? 1 : 0;
                    }
                    if (isset($permit["read"])) {
                        $privilege->read = $permit["read"] == true ? 1 : 0;
                    }
                    if (isset($permit["update"])) {
                        $privilege->update = $permit["update"] == true ? 1 : 0;
                    }
                    $privilege->save();
                }
            } catch (\Throwable $exception) {
                DB::rollBack();
                throw new \Exception($exception->getMessage());
            }
        });
    }
    public function fix($user_id): void
    {
        DB::transaction(function () use ($user_id) {
            try {
                $user = User::findOrFail($user_id);
                $modules = Module::pluck('id')->toArray();
                $user->modules()->sync($modules);

                if ($user->role_id == 1) {
                    $privileges = Permission::where('user_id', $user->id)->get();
                    foreach ($privileges as $privilege) {
                        $module = Module::findOrFail($privilege->module_id);
                        $privilege->fill([
                            'create' => $module->create,
                            'read' => $module->read,
                            'update' => $module->update
                        ]);
                        $privilege->save();
                    }
                }
            } catch (\Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });
    }
}