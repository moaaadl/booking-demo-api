<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\Reservation;
use App\Services\Notifications\ReservationNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendReservationReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public bool $afterCommit = true;
    public int $tries = 3;
    public int $timeout = 20;

    public function __construct(private readonly int $reservationId)
    {
    }

    public function handle(ReservationNotificationService $notificationService): void
    {
        // Déduplication : vérifier si nous avons déjà envoyé un rappel pour cette réservation
        $alreadySent = Notification::where('id_reservation', $this->reservationId)
            ->where('id_type_notification', ReservationNotificationService::TYPE_RAPPEL_RESERVATION)
            ->exists();

        if ($alreadySent) {
            Log::info('Rappel dupliqué ignoré (déjà envoyé)', [
                'reservation_id' => $this->reservationId,
            ]);
            return;
        }

        $reservation = Reservation::with(['client.user'])
            ->whereKey($this->reservationId)
            ->first();

        if (!$reservation) {
            Log::warning('Réservation introuvable pour le job de rappel', [
                'reservation_id' => $this->reservationId,
            ]);
            return;
        }

        if ((int) $reservation->id_status_reservation !== ReservationNotificationService::STATUS_RESERVATION_CONFIRMEE) {
            Log::info('Rappel ignoré pour une réservation non confirmée', [
                'reservation_id' => $reservation->id_reservation,
                'status' => $reservation->id_status_reservation,
            ]);
            return;
        }

        $notificationService->sendReminderNotification($reservation);
    }

    public function backoff(): array
    {
        return [10, 60, 300];
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Échec du job de rappel après plusieurs tentatives', [
            'reservation_id' => $this->reservationId,
            'error' => $exception->getMessage(),
        ]);
    }
}
