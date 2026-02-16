<?php

namespace App\Services\Notifications;

use App\Models\Reservation;
use App\Services\ExpoNotificationService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ReservationNotificationService
{
    public const STATUS_APPROVED = 2;

    public function __construct(private readonly ExpoNotificationService $expoNotificationService)
    {
    }

    public function sendApprovalNotification(Reservation $reservation): void
    {
        $user = $reservation->client?->user;

        if (!$user) {
            Log::warning('No user found for reservation approval notification', [
                'reservation_id' => $reservation->id_reservation,
                'client_id' => $reservation->id_client,
            ]);
            return;
        }

        $title = 'Réservation confirmée';
        $body = sprintf(
            'Votre réservation %s est confirmée pour le %s de %s à %s.',
            $reservation->code_reservation ?? '#'.($reservation->id_reservation),
            optional($reservation->date_reservation)->format('d/m/Y'),
            $reservation->horaire_debut_reservation,
            $reservation->horaire_fin_reservation
        );

        $payload = [
            'type' => 'reservation_approved',
            'reservation_id' => $reservation->id_reservation,
            'code' => $reservation->code_reservation,
            'service_id' => $reservation->id_service,
        ];

        $response = $this->expoNotificationService->sendToUser($user, $title, $body, $payload);

        Log::info('Reservation approval notification dispatched', [
            'reservation_id' => $reservation->id_reservation,
            'user_id' => $user->id,
            'response' => $this->truncateResponse($response),
        ]);
    }

    public function sendReminderNotification(Reservation $reservation): void
    {
        $user = $reservation->client?->user;

        if (!$user) {
            Log::warning('No user found for reservation reminder', [
                'reservation_id' => $reservation->id_reservation,
                'client_id' => $reservation->id_client,
            ]);
            return;
        }

        $title = 'Rappel de réservation';
        $body = sprintf(
            'Rappel : réservation %s demain à %s.',
            $reservation->code_reservation ?? '#'.($reservation->id_reservation),
            $reservation->horaire_debut_reservation
        );

        $payload = [
            'type' => 'reservation_reminder',
            'reservation_id' => $reservation->id_reservation,
            'code' => $reservation->code_reservation,
            'service_id' => $reservation->id_service,
        ];

        $response = $this->expoNotificationService->sendToUser($user, $title, $body, $payload);

        Log::info('Reservation reminder notification dispatched', [
            'reservation_id' => $reservation->id_reservation,
            'user_id' => $user->id,
            'response' => $this->truncateResponse($response),
        ]);
    }

    private function truncateResponse(mixed $response): mixed
    {
        if (is_string($response) && Str::length($response) > 500) {
            return Str::substr($response, 0, 500).'...';
        }

        return $response;
    }
}
