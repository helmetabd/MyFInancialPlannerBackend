<?php

namespace App\Console\Commands;

use App\Modules\UserPermissionModule;
use Illuminate\Console\Command;

class FixPrivilege extends Command
{
    protected $signature = 'system:fix-privilege {--uid=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix user privilege';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $uid = (int) $this->option('uid');
        $interface = new UserPermissionModule();
        $interface->fix($uid);
    }
}
