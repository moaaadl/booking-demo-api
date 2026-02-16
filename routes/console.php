<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ─── Scheduled Tasks ──────────────────────────────────────────

// Poll for admin status changes every minute
Schedule::command('notifications:check-status-changes')
    ->everyMinute()
    ->withoutOverlapping();

// Daily reminder for tomorrow's confirmed reservations
Schedule::command('reservations:send-reminders')
    ->dailyAt('08:00')
    ->withoutOverlapping();
