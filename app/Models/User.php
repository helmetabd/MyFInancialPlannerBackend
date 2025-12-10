<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Modules\UserPermissionModule;
use App\Traits\ModelNameTrait;
use App\Traits\TrackerTrait;
use App\Traits\UserLoggable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, ModelNameTrait, TrackerTrait, UserLoggable;

    protected $fillable = [
        'id',
        'status',
        'name',
        'email',
        'password',
        'nickname',
        'phone',
        'avatar',
        'role_id',
        'last_login',
        'settings',
    ];
    protected static function booted(): void
    {
        static::updating(function ($model) {
            if ($model->status != 1) {
                PersonalAccessToken::where([
                    ['tokenable_type', User::class],
                    ['tokenable_id', $model->id]
                ])->delete();
            }
        });
    }
    protected function settings(): Attribute
    {
        return Attribute::make(
            set: fn($value) => json_encode($value),
            get: fn($value) => json_decode($value),
        );
    }
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function lastLogin(): Attribute
    {
        return Attribute::make(
            get: fn($value) => !is_null($value) ? Carbon::parse($value, 'Asia/Jakarta')->toDateTimeString() : null
        );
    }
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'permissions', 'user_id', 'module_id');
    }
    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }
    public function getPermissions()
    {
        $this->loadMissing('permissions');
        $permissions = [];

        foreach ($this->permissions as $permission) {
            $permission_name = '';
            if ($permission->module->parent != null) {
                if ($permission->module->parent->parent != null) {
                    $permission_name = $permission->module->parent->parent->name . '.' . $permission->module->parent->name . '.' . $permission->module->name;
                } else {
                    $permission_name = $permission->module->parent->name . '.' . $permission->module->name;
                }
            } else {
                $permission_name = $permission->module->name;
            }
            ;
            $ability = [
                'module' => $permission_name,
                'create' => $permission->create,
                'read' => $permission->read,
                'update' => $permission->update,
            ];
            array_push($permissions, $ability);
        }
        return $permissions;
    }
    public function fixPrivileges()
    {
        $interface = new UserPermissionModule();
        $interface->fix($this->id);
    }
}

