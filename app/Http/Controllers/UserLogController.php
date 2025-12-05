<?php

namespace App\Http\Controllers;

use App\Modules\UserLogModule;
use App\Http\Resources\UserLogResource;
use Illuminate\Http\Request;

class UserLogController extends Controller
{
    public function __construct(private UserLogModule $interface)
    {

    }
    public function indexByUser(Request $request, $user_id)
    {
        $data = UserLogModule::indexByUser((int) $user_id, $request);
        return UserLogResource::collection($data);
    }
}
