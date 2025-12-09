<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'App' => 'Base Backend',
        'Version' => config('version.app_version')
    ], 200);
});
