<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $module_name = '';
        if ($this->module->parent != null) {
            if ($this->module->parent->parent != null) {
                $module_name = $this->module->parent->parent->name . '.' . $this->module->parent->name . '.' . $this->module->name;
            } else {
                $module_name = $this->module->parent->name . '.' . $this->module->name;
            }
        } else {
            $module_name = $this->module->name;
        }
        ;
        return [
            "id" => $this->module_id,
            "module_name" => $module_name,
            "create" => $this->create,
            "read" => $this->read,
            "update" => $this->update,
        ];
    }
}
