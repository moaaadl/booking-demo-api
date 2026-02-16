<?php

namespace App\Services\Reservations;

use App\Events\ReservationApproved;
use App\Models\Reservation;
use App\Services\Notifications\ReservationNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationApprovalService
{
    public function __construct(private readonly ReservationNotificationService $notificationService)
    {
    }

    public function approve(Reservation $reservation): Reservation
    {
        if ((int) $reservation->id_status_reservation === ReservationNotificationService::STATUS_APPROVED) {
            return $reservation;
        }

        return DB::transaction(function () use ($reservation) {
            $reservation->id_status_reservation = ReservationNotificationService::STATUS_APPROVED;
            $reservation->save();

            event(new ReservationApproved($reservation));

            Log::info('Reservation approved', [
                'reservation_id' => $reservation->id_reservation,
                'status' => $reservation->id_status_reservation,
            ]);

            return $reservation;
        });
    }
}
