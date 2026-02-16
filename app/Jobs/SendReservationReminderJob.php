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
        // Deduplication: check if we already sent a reminder for this reservation
        $alreadySent = Notification::where('id_reservation', $this->reservationId)
            ->where('id_type_notification', ReservationNotificationService::TYPE_RAPPEL_RESERVATION)
            ->exists();

        if ($alreadySent) {
            Log::info('Skipping duplicate reminder (already sent)', [
                'reservation_id' => $this->reservationId,
            ]);
            return;
        }

        $reservation = Reservation::with(['client.user'])
            ->whereKey($this->reservationId)
            ->first();

        if (!$reservation) {
            Log::warning('Reservation not found for reminder job', [
                'reservation_id' => $this->reservationId,
            ]);
            return;
        }

        if ((int) $reservation->id_status_reservation !== ReservationNotificationService::STATUS_RESERVATION_CONFIRMEE) {
            Log::info('Skipping reminder for non-confirmed reservation', [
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
        Log::error('Reminder job failed after retries', [
            'reservation_id' => $this->reservationId,
            'error' => $exception->getMessage(),
        ]);
    }
}
