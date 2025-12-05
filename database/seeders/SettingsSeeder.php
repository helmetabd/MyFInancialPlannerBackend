<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $pandawa_api = Setting::where('name', 'pandawa_api')->firstOrNew();
        $pandawa_api->fill([
            'display_name' => 'Pandawa Api',
            'scope' => 'system',
            'type' => 'string',
            'value' => 'https://pandawa.genahdc.net/api',
            'description' => 'pandawa api url',
        ]);
        $pandawa_api->save();

        $pandawa_token = Setting::where('name', 'pandawa_token')->firstOrNew();
        $pandawa_token->fill([
            'display_name' => 'Pandawa Token',
            'scope' => 'system',
            'type' => 'string',
            'value' => '',
            'description' => 'pandawa api token',
        ]);
        $pandawa_token->save();

        $api_su_mode = Setting::where('name', 'api_su_mode')->firstOrNew();
        $api_su_mode->fill([
            'display_name' => 'Api SU Mode',
            'scope' => 'system',
            'type' => 'bool',
            'value' => 1,
            'description' => 'SU Mode in api fetching',
        ]);
        $api_su_mode->save();

        $pandawa_sync = Setting::where('name', 'pandawa_sync')->firstOrNew();
        $pandawa_sync->fill([
            'display_name' => 'Pandawa Sync',
            'scope' => 'system',
            'type' => 'bool',
            'value' => 0,
            'description' => 'Employee changes reflected to pandawa',
        ]);
        $pandawa_sync->save();

        $maintainer = Setting::where('name', 'maintainer')->firstOrNew();
        $maintainer->fill([
            'display_name' => 'Maintainer',
            'scope' => 'danger_zone',
            'type' => 'select_multiple',
            'value' => ["2","178","413","139","815","1","814"],
            'description' => 'User yang dapat akses selama maintenance',
        ]);
        $maintainer->save();
    }
}
