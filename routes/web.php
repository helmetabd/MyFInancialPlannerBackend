<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'App' => 'Anjani Backend',
        'Version' => config('version.app_version')
    ], 200);
});
