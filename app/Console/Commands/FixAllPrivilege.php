<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Modules\UserPermissionModule;
use Illuminate\Console\Command;

class FixAllPrivilege extends Command
{
    protected $signature = 'system:fix-all-privilege';

    protected $description = 'Fix user privilege';

    public function handle()
    {
        $interface = new UserPermissionModule();
        $users = User::pluck('id');
        foreach($users as $user_id){
            $interface->fix($user_id);
        }
    }
}
