<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Module\ModuleResource;
use App\Models\Module;
use DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Modules\SettingsModule;
use Throwable;

class SettingsController extends Controller
{
    private $interface;
    public function __construct()
    {
        $this->interface = new SettingsModule();
    }
    public function index(): JsonResponse
    {
        $data = $this->interface->index();
        return ResponseHelper::json(200, $data);
    }
    public function update(Request $request): JsonResponse
    {
        $this->interface->update((object) $request->all());
        return ResponseHelper::json(200, null, 'Update settings berhasil!');
    }
    public function getUsers(): JsonResponse
    {
        $data = $this->interface->getUsers();
        return ResponseHelper::json(200, $data);
    }
    public function moduleIndex()
    {
        $module = Module::whereNull('parent_id')->whereHas('childs')->get();
        $data = [
            'modules' => ModuleResource::collection($module),
            'permission' => Module::get()
        ];
        return ResponseHelper::json(200, $data);
    }
    public function moduleStore(Request $request)
    {
        DB::transaction(function () use ($request) {
            try {
                $module = new Module();
                $module->display_name = $request->name;
                $module->parent()->associate($request->parent);
                $module->save();
            } catch (Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });
    }
    public function moduleUpdate(Request $request)
    {
        DB::transaction(function () use ($request) {
            try {
                $request_mods = $request->all();
                foreach ($request_mods as $mod) {
                    $mod = (object) $mod;
                    $module = Module::findOrFail($mod->id);
                    $module->fill([
                        'create' => $mod->create,
                        'read' => $mod->read,
                        'update' => $mod->update,
                        'under_only' => $mod->under_only,
                    ]);
                    $module->save();
                }
            } catch (Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });
    }
    public function moduleDelete($id)
    {
        DB::transaction(function () use ($id) {
            try {
                $mod = Module::findOrFail($id);
                $childs = Module::where('parent_id', $id)->get();
                foreach ($childs as $child) {
                    $child->delete();
                }
                $mod->delete();
            } catch (Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
        });
    }
}
