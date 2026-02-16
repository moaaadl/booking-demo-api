<?php

namespace App\Listeners;

use App\Events\ReservationApproved;
use App\Services\Notifications\ReservationNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendReservationApprovedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public bool $afterCommit = true;
    public int $tries = 3;
    public int $timeout = 15;

    public function __construct(private readonly ReservationNotificationService $notificationService)
    {
    }

    public function handle(ReservationApproved $event): void
    {
        try {
            $this->notificationService->sendApprovalNotification($event->reservation);
        } catch (\Throwable $exception) {
            Log::error('Failed to send approval notification', [
                'reservation_id' => $event->reservation->id_reservation ?? null,
                'error' => $exception->getMessage(),
            ]);

            // Re-throw to let queue retry policy handle transient failures.
            throw $exception;
        }
    }

    public function backoff(): array
    {
        return [5, 30, 120]; // seconds
    }

    public function failed(ReservationApproved $event, \Throwable $exception): void
    {
        Log::error('Approval notification permanently failed after retries', [
            'reservation_id' => $event->reservation->id_reservation ?? null,
            'error' => $exception->getMessage(),
        ]);
    }
}
