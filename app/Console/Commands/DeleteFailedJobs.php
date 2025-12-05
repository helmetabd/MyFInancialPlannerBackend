<?php

namespace App\Console\Commands;

use DB;
use Illuminate\Console\Command;

class DeleteFailedJobs extends Command
{
    protected $signature = 'system:delete-failed-jobs';
    protected $description = 'Delete failed jobs over 7 days old';

    public function handle()
    {
        DB::table('failed_jobs')->where('failed_at', '<', now()->subDays(7))->delete();
    }
}
