<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('settings')->delete();
        
        \DB::table('settings')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'pandawa_api',
                'display_name' => 'Pandawa Api',
                'scope' => 'system',
                'type' => 'string',
                'value' => '"https:\\/\\/pandawa.genahdc.net\\/api"',
                'description' => 'pandawa api url',
                'created_by' => 178,
                'created_at' => '2024-10-23 09:35:38',
                'updated_by' => NULL,
                'updated_at' => '2024-10-23 09:35:38',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'pandawa_token',
                'display_name' => 'Pandawa Token',
                'scope' => 'system',
                'type' => 'string',
                'value' => '"fd41638fe977dd578e9cc41c25479513"',
                'description' => 'pandawa api token',
                'created_by' => 178,
                'created_at' => '2024-10-23 09:35:38',
                'updated_by' => NULL,
                'updated_at' => '2024-10-23 09:35:38',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'api_su_mode',
                'display_name' => 'Api SU Mode',
                'scope' => 'system',
                'type' => 'bool',
                'value' => '"1"',
                'description' => 'SU Mode in api fetching',
                'created_by' => 178,
                'created_at' => '2024-10-23 09:35:38',
                'updated_by' => NULL,
                'updated_at' => '2024-10-23 09:35:38',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'maintainer',
                'display_name' => 'Maintainer',
                'scope' => 'danger_zone',
                'type' => 'select_multiple',
                // 'value' => '["2","178","413","139","815","1","814"]',
                'value' => '["1"]',
                'description' => 'User yang dapat akses selama maintenance',
                'created_by' => 178,
                'created_at' => '2024-10-23 09:35:38',
                'updated_by' => NULL,
                'updated_at' => '2024-10-23 09:35:38',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'semar_api',
                'display_name' => 'Semar Api',
                'scope' => 'system',
                'type' => 'string',
                'value' => '"https:\\/\\/semar.genah.net\\/api"',
                'description' => NULL,
                'created_by' => 178,
                'created_at' => '2024-10-23 09:35:38',
                'updated_by' => NULL,
                'updated_at' => '2024-10-23 09:35:38',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'semar_token',
                'display_name' => 'Semar Token',
                'scope' => 'system',
                'type' => 'string',
                'value' => '"telo godog"',
                'description' => NULL,
                'created_by' => 178,
                'created_at' => '2024-10-23 09:35:38',
                'updated_by' => NULL,
                'updated_at' => '2024-10-23 09:35:38',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'pandawa_sync',
                'display_name' => 'Pandawa Sync',
                'scope' => 'system',
                'type' => 'bool',
                'value' => '"0"',
                'description' => 'Employee changes reflected to pandawa',
                'created_by' => 178,
                'created_at' => '2024-10-23 09:35:38',
                'updated_by' => NULL,
                'updated_at' => '2024-10-23 09:35:38',
            )
        ));
    }
}