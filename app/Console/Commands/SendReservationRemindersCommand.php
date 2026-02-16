<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\Reservation;
use App\Services\Notifications\ReservationNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendReservationRemindersCommand extends Command
{
    protected $signature = 'reservations:send-reminders';

    protected $description = 'Envoyer des notifications de rappel pour les réservations confirmées prévues demain.';

    public function __construct(private readonly ReservationNotificationService $notificationService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $tomorrow = Carbon::tomorrow();
        $this->info(sprintf('Recherche des réservations confirmées pour le %s', $tomorrow->toDateString()));

        $reservations = Reservation::with(['client.user'])
            ->whereDate('date_reservation', $tomorrow)
            ->where('id_status_reservation', ReservationNotificationService::STATUS_RESERVATION_CONFIRMEE)
            ->get();

        $count = 0;

        foreach ($reservations as $reservation) {
            // Déduplication : ignorer si nous avons déjà envoyé un rappel
            $alreadySent = Notification::where('id_reservation', $reservation->id_reservation)
                ->where('id_type_notification', ReservationNotificationService::TYPE_RAPPEL_RESERVATION)
                ->exists();

            if ($alreadySent) {
                $this->info("Ignorer la réservation #{$reservation->id_reservation} — rappel déjà envoyé.");
                continue;
            }

            $this->notificationService->sendReminderNotification($reservation);
            $count++;
        }

        Log::info('Envoi des rappels de réservation terminé', [
            'date'  => $tomorrow->toDateString(),
            'envoyés'  => $count,
        ]);

        $this->info("{$count} rappel(s) envoyé(s).");

        return Command::SUCCESS;
    }
}
