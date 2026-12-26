<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Runs only if the server's cron calls "php artisan schedule:run" every minute.
Schedule::command('app:backup-database')
    ->dailyAt('03:00')
    ->timezone('Asia/Kuala_Lumpur')
    ->withoutOverlapping();
