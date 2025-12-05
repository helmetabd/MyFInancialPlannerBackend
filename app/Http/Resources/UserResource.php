<?php

namespace App\Http\Resources;

use App\Http\Resources\Employee\BasicEmployeeResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'name' => $this->name,
            'nickname' => $this->nickname,
            'phone' => $this->phone,
            'email' => $this->email,
            'avatar' => $this->avatar,
            'last_login' => $this->last_login,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'role' => RoleResource::make($this->whenLoaded('role')),
            'permissions' => PermissionResource::collection($this->whenLoaded('permissions')),
            'creator' => TrackerResource::make($this->whenLoaded('creator')),
            'updater' => TrackerResource::make($this->whenLoaded('updater')),
        ];
    }
}
