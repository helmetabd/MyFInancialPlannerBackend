<?php

namespace App\Http\Middleware;

use App\Helpers\SettingsHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiClientMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $signature = $request->header('X-Signature');
        if (is_null($signature)) {
            abort(401, 'Back Off!!!');
        }
        $key = SettingsHelper::get_setting_value('yudhistira_client_token');
        $validator = $signature == $key ? true : false;
        if (!$validator) {
            abort(401, "Seems you don't have valid token...");
        }
        return $next($request);
    }
}
