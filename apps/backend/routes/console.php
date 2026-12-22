<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

// Scheduler heartbeat: proves the scheduler actually executes (M1.1 acceptance).
Schedule::call(function () {
    Storage::put('health/scheduler-heartbeat.log', 'heartbeat:'.now()->toIso8601String());
})->everyMinute()->name('scheduler-heartbeat');
