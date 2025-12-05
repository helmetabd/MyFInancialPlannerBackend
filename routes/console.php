<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Clear user logs older than 60 days
Schedule::command('app:clear-user-log')->dailyAt('00:00')->timezone('Asia/Jakarta');
