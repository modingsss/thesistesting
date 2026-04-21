<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule automatic absence marking
// Runs daily at 11:59 PM to mark employees absent if they didn't check in
Schedule::command('attendance:mark-absences')->dailyAt('23:59');
