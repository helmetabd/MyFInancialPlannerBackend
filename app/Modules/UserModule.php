<?php

namespace App\Modules;
use App\Enums\StatusEnum;
use App\Helpers\FrontendSelect2Helper;
use App\Http\Requests\UserForm;
use App\Http\Requests\UserUpdateForm;
use App\Http\Resources\UserResource;
use App\Interfaces\UserModuleInterface;
use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UserPasswordForm;
use App\Http\Requests\UserAvatarForm;
use App\Helpers\FileUploaderHelper;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class UserModule implements UserModuleInterface
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perpage = $request->perpage ?? 10;
        $search = $request->search;
        $orderBy = $request->order_by;
        $sort = $request->sort;

        $data = User::with('role')
            ->when(!is_null($search), function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")->orWHere('email', 'like', "%$search%");
                });
            })
            ->orderBy($orderBy, $sort)
            ->paginate($perpage)
            ->onEachSide(0);
        return UserResource::collection($data);
    }
    public function create(): array
    {
        $currentRoleId = auth()->user()?->role_id ?? 1;
        $roles = Role::where('id', '>=', $currentRoleId)->pluck('display_name', 'id')->toArray();
        $params = [
            'role' => FrontendSelect2Helper::convert($roles)
        ];
        return ['data' => $params];
    }
    public function store(UserForm $request): void
    {
        DB::transaction(function () use ($request) {
            try {
                $user = new User();
                $user->fill($request->validated());
                $user->password = Hash::make($request->password);
                $user->role()->associate($request->role);
                $user->save();

                $modules = Module::pluck('id')->toArray();
                $user->modules()->sync($modules);
            } catch (\Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });
    }
    public function show($id): UserResource
    {
        $user = User::with('role', 'creator', 'updater')->findOrFail($id);
        return UserResource::make($user);
    }
    public function edit($id): object
    {
        $data = User::findOrFail($id);
        $currentRoleId = auth()->user()?->role_id ?? 1;
        $roles = Role::where('id', '>=', $currentRoleId)->pluck('display_name', 'id')->toArray();
        $params = [
            'role' => FrontendSelect2Helper::convert($roles),
            'status' => StatusEnum::toArray()
        ];
        return (object) ['data' => $data, 'params' => $params];
    }
    public function update(UserUpdateForm $request, $id): void
    {
        DB::transaction(function () use ($request, $id) {
            try {
                $user = User::findOrFail($id);
                $user->fill($request->validated());
                $user->role()->associate($request->role);
                $user->save();
                if ($user->role_id == 1) {
                    $user->fixPrivileges();
                }
            } catch (\Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });
    }
    public function updatePassword(UserPasswordForm $request, $id): void
    {
        DB::transaction(function () use ($request, $id) {
            try {
                $user = User::findOrFail($id);
                $user->password = Hash::make($request->password);
                $user->save();
            } catch (\Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });
    }
    public function uploadAvatar(UserAvatarForm $request, $id): string
    {
        // follow the provided reference for handling cropped image and conversion
        $file = $request->file('photo');
        $tmp_upload = FileUploaderHelper::store($file, 'tmp');

        $tmp_path = $tmp_upload->path;
        $file_name = $tmp_upload->name;

        $tmp_storage_path = "public/{$tmp_path}";
        $new_storage_path = 'public/uploads/user/avatar';
        $new_public_path = "storage/uploads/user/avatar/{$file_name}.webp";

        if (!Storage::exists($new_storage_path)) {
            Storage::makeDirectory($new_storage_path);
        }

        if (Storage::exists($tmp_storage_path)) {
            $manager = new ImageManager(new Driver());

            $img = $manager->read(public_path($tmp_upload->public_path));
            $img->toWebp();
            $img->save(public_path($new_public_path));
            if (Storage::exists($tmp_storage_path)) {
                Storage::delete($tmp_storage_path);
            }
        }

        // update user and related employee avatar/photo if exists
        DB::transaction(function () use ($id, $new_public_path) {
            try {
                $user = User::findOrFail($id);
                $old_avatar = $user->avatar;
                $user->avatar = $new_public_path;
                $user->save();

                // no employee model in this project; only update user avatar

                // cleanup old user avatar
                if (!is_null($old_avatar)) {
                    $old_avatar_storage_path = str($old_avatar)->replace('storage/', 'public/');
                    if (Storage::exists($old_avatar_storage_path)) {
                        Storage::delete($old_avatar_storage_path);
                    }
                }
            } catch (\Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });

        return $new_public_path;
    }
}