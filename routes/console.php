<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ─── Tâches Planifiées ──────────────────────────────────────────

// Vérifier les changements de statut administrateur chaque minute
Schedule::command('notifications:check-status-changes')
    ->everyMinute()
    ->withoutOverlapping();

// Rappel quotidien pour les réservations confirmées de demain (à 08h00)
Schedule::command('reservations:send-reminders')
    ->dailyAt('08:00')
    ->withoutOverlapping();
