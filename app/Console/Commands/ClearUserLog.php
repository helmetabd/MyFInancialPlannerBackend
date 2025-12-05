<?php

namespace App\Console\Commands;

use App\Models\UserLog;
use Illuminate\Console\Command;

class ClearUserLog extends Command
{
    protected $signature = 'app:clear-user-log';

    protected $description = 'Clear user logs older than 60 days';

    public function handle()
    {
        UserLog::where('created_at', '<', now()->subDays(60))->delete();
    }
}
