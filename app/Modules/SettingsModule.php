<?php

namespace App\Modules;

use App\Helpers\SettingsHelper;
use App\Helpers\FrontendSelect2Helper;
use App\Interfaces\SettingsModuleInterface;
use App\Models\Setting;
use App\Models\User;
use DB;
use Illuminate\Support\Collection;

class SettingsModule implements SettingsModuleInterface
{
    public function index(): Collection
    {
        $settings = Setting::get();
        $data = collect();
        foreach ($settings as $setting) {
            $res = (object) [
                'id' => $setting->id,
                'name' => $setting->name,
                'display_name' => $setting->display_name,
                'scope' => $setting->scope,
                'type' => $setting->type,
                'value' => $setting->type == 'select_multiple' ? array_map('intval', $setting->value) : $setting->value,
                'description' => $setting->description,
                'created_by' => $setting->created_by,
                'updated_by' => $setting->updated_by,
            ];
            $data->push($res);
        }
        return $data;
    }
    public function update(object $request): void
    {
        DB::transaction(function () use ($request) {
            try {
                $settings = $request->settings;
                foreach ($settings as $key => $val) {
                    $setting = Setting::where('name', $key)->first();
                    if ($setting != null) {
                        switch ($setting->type) {
                            case 'bool':
                                $setting->value = $val[0];
                                break;

                            case 'select_multiple':
                                $value = explode(',', $val);
                                $setting->value = $value;
                                break;

                            default:
                                $setting->value = $val;
                                break;
                        }
                        $setting->save();
                    }
                }
            } catch (\Throwable $exception) {
                DB::rollBack();
                throw $exception;
            }
            SettingsHelper::update_settings(Setting::get());
        });
    }
    public function getUsers(): Collection
    {
        return FrontendSelect2Helper::convert(User::pluck('name', 'id')->toArray());
    }
}