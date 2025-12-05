<?php

namespace App\Modules;

use App\Jobs\WriteUserLog;
use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLogModule
{
    public static function write(string $action, int|null $auth_id = null, string|null $route = null)
    {
        if (is_null($auth_id)) {
            $auth_id = Auth::id();
        }
        if(!is_null($auth_id)){
            WriteUserLog::dispatch($auth_id, $action, $route);
        }
    }
    public static function indexByUser(int $userId, Request $request)
    {
        $perPage = $request->perpage ?? 10;
        $search = $request->search;
        $orderBy = $request->order_by;
        $sort = $request->sort;
        return UserLog::where('user_id', $userId)
            ->when(!is_null($search), function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('action', 'like', "%$search%");
                });
            })
            ->when(!is_null($orderBy), function ($query) use ($orderBy, $sort) {
                $query->orderBy($orderBy, $sort);
            })
            ->when($orderBy == null, function ($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->paginate($perPage)
            ->onEachSide(0);
    }
}