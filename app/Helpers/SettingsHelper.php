<?php

namespace App\Helpers;

use App\Models\Settings;
use Illuminate\Support\Facades\Storage;

class SettingsHelper
{
    public static function get_setting($setting_name, $default = null)
    {
        $storage = Storage::disk('')->get('settings.json');
        $settings = collect(json_decode($storage));
        $setting = collect();

        if (!is_null($settings->where('name', $setting_name)->first())) {
            $setting->put($setting_name, $settings->where('name', $setting_name)->first());
        } else {
            $setting->put($setting_name, $default);
        }
        return $setting->get($setting_name);
    }

    public static function is_active(string $setting_name): bool
    {
        $storage = Storage::disk('')->get('settings.json');
        $settings = collect(json_decode($storage));
        $setting = $settings->where('name', $setting_name)->first();
        if (!is_null($setting)) {
            if ($setting->type == 'bool') {
                return $setting->value == 1 ? true : false;
            }
        }
        return false;
    }

    public static function get_setting_value(string $setting_name, $default = null)
    {
        $storage = Storage::disk('')->get('settings.json');
        $settings = collect(json_decode($storage));
        $setting = $settings->where('name', $setting_name)->first();
        if (!is_null($setting)) {
            if ($setting->type == 'bool') {
                return intval($setting->value) == 1 ? true : false;
            }
            return $setting->value;
        }
        return $default;
    }

    public static function update_settings($settings)
    {
        Storage::disk('')->put('settings.json', json_encode($settings));
    }
}
