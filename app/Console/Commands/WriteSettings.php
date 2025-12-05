<?php

namespace App\Console\Commands;

use App\Helpers\SettingsHelper;
use App\Models\Setting;
use Illuminate\Console\Command;

class WriteSettings extends Command
{
    protected $signature = 'system:write-settings';
    protected $description = 'Write settings static file';
    public function handle()
    {
        SettingsHelper::update_settings(Setting::get());
        echo "Settings static file has been writen!";
    }
}
