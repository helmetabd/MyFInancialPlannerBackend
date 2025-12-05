<?php

namespace App\Http\Resources\Module;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModuleChildResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "parent_id" => $this->parent_id,
            "name" => $this->name,
            "display_name" => $this->display_name,
            "create" => $this->create,
            "read" => $this->read,
            "update" => $this->update,
            "under_only" => $this->under_only,
            "childs" => GrandChildResource::collection($this->childs)
        ];
    }
}
