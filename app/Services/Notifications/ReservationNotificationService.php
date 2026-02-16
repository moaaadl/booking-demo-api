<?php

namespace App\Services\Notifications;

use App\Models\DemandeReservation;
use App\Models\Notification;
use App\Models\Reservation;
use App\Services\ExpoNotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReservationNotificationService
{
    // Status IDs (matching seeders)
    public const STATUS_DEMANDE_EN_ATTENTE = 1;
    public const STATUS_DEMANDE_CONFIRMEE  = 2;
    public const STATUS_DEMANDE_REFUSEE    = 3;
    public const STATUS_DEMANDE_ANNULEE    = 4;

    public const STATUS_RESERVATION_CONFIRMEE = 2;
    public const STATUS_RESERVATION_REFUSEE   = 3;
    public const STATUS_RESERVATION_ANNULEE   = 4;

    // Notification type IDs (matching TypeNotificationsSeeder)
    public const TYPE_NOUVELLE_DEMANDE          = 1;
    public const TYPE_DEMANDE_CONFIRMEE         = 2;
    public const TYPE_DEMANDE_REFUSEE           = 3;
    public const TYPE_DEMANDE_ANNULEE_ADMIN     = 4;
    public const TYPE_DEMANDE_ANNULEE_CLIENT    = 5;
    public const TYPE_RESERVATION_ANNULEE       = 6;
    public const TYPE_RAPPEL_RESERVATION        = 7;

    public function __construct(private readonly ExpoNotificationService $expoNotificationService)
    {
    }

    // ─── 1. User submits a new demande ─────────────────────────
    public function sendNewDemandeNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $title = 'Demande soumise';
        $body  = sprintf(
            'Votre demande de reservation %s pour le %s de %s à %s a été soumise avec succès.',
            $demande->service->libelle_service ?? $demande->code_demande_reservation,
            optional($demande->date_demande_reservation)->format('d/m/Y'),
            Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i'),
            Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i')
        );

        $this->dispatch($user, $title, $body, self::TYPE_NOUVELLE_DEMANDE, $demande->id_client, [
            'type' => 'nouvelle_demande',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 2. Admin confirms a demande ───────────────────────────
    public function sendDemandeConfirmedNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $title = 'Demande confirmée ✅';
        $body  = sprintf(
            'Votre demande de reservation %s pour le %s de %s à %s a été confirmée.',
            $demande->service->libelle_service ?? $demande->code_demande_reservation,
            optional($demande->date_demande_reservation)->format('d/m/Y'),
            Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i'),
            Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i')
        );

        $this->dispatch($user, $title, $body, self::TYPE_DEMANDE_CONFIRMEE, $demande->id_client, [
            'type' => 'demande_confirmee',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 3. Admin refuses a demande ────────────────────────────
    public function sendDemandeRefusedNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $title = 'Demande refusée ❌';
        $body  = sprintf(
            'Votre demande de reservation %s pour le %s de %s à %s a été refusée.',
            $demande->service->libelle_service ?? $demande->code_demande_reservation,
            optional($demande->date_demande_reservation)->format('d/m/Y'),
            Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i'),
            Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i')
        );

        $this->dispatch($user, $title, $body, self::TYPE_DEMANDE_REFUSEE, $demande->id_client, [
            'type' => 'demande_refusee',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 4. Admin cancels a demande ────────────────────────────
    public function sendDemandeCancelledByAdminNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $title = 'Demande annulée';
        $body  = sprintf(
            'Votre demande de reservation %s pour le %s de %s à %s a été annulée par l\'administration.',
            $demande->service->libelle_service ?? $demande->code_demande_reservation,
            optional($demande->date_demande_reservation)->format('d/m/Y'),
            Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i'),
            Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i')
        );

        $this->dispatch($user, $title, $body, self::TYPE_DEMANDE_ANNULEE_ADMIN, $demande->id_client, [
            'type' => 'demande_annulee_admin',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 5. User cancels their own demande ─────────────────────
    public function sendUserCancelledDemandeNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $title = 'Demande annulée';
        $body  = sprintf(
            'Vous avez annulé votre demande de reservation %s pour le %s de %s à %s.',
            $demande->service->libelle_service ?? $demande->code_demande_reservation,
            optional($demande->date_demande_reservation)->format('d/m/Y'),
            Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i'),
            Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i')
        );

        $this->dispatch($user, $title, $body, self::TYPE_DEMANDE_ANNULEE_CLIENT, $demande->id_client, [
            'type' => 'demande_annulee_client',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 6. Reservation cancelled (by admin) ───────────────────
    public function sendReservationCancelledNotification(Reservation $reservation): void
    {
        $user = $reservation->client?->user;
        if (!$user) return;

        $title = 'Réservation annulée';
        $body  = sprintf(
            'Votre réservation %s du %s a été annulée par l\'administration.',
            $reservation->service->libelle_service ?? $reservation->code_reservation,
            optional($reservation->date_reservation)->format('d/m/Y')
        );

        $this->dispatch($user, $title, $body, self::TYPE_RESERVATION_ANNULEE, $reservation->id_client, [
            'type' => 'reservation_annulee',
            'reservation_id' => $reservation->id_reservation,
        ], null, $reservation->id_reservation);
    }

    // ─── 7. Reservation reminder (tomorrow) ────────────────────
    public function sendReminderNotification(Reservation $reservation): void
    {
        $user = $reservation->client?->user;
        if (!$user) return;

        $title = 'Rappel de réservation';
        $body  = sprintf(
            'Rappel : vous avez une réservation %s demain à %s.',
            $reservation->service->libelle_service ?? $reservation->code_reservation,
            Carbon::parse($reservation->horaire_debut_reservation)->format('H:i')
        );

        $this->dispatch($user, $title, $body, self::TYPE_RAPPEL_RESERVATION, $reservation->id_client, [
            'type' => 'reservation_reminder',
            'reservation_id' => $reservation->id_reservation,
        ], null, $reservation->id_reservation);
    }

    // ─── Core dispatch helper ──────────────────────────────────
    private function dispatch(
        $user,
        string $title,
        string $body,
        int $typeId,
        ?int $clientId,
        array $pushData,
        ?int $demandeId,
        ?int $reservationId
    ): void {
        // 1. Send push notification via Expo
        try {
            $this->expoNotificationService->sendToUser($user, $title, $body, $pushData);
        } catch (\Throwable $e) {
            Log::error('Push notification failed', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
        }

        // 2. Save in-app notification record
        try {
            $now = Carbon::now();
            Notification::create([
                'titre_notification'       => $title,
                'message_notification'     => $body,
                'date_notification'        => $now->toDateString(),
                'heure_notification'       => $now->toTimeString(),
                'est_lue_notification'     => false,
                'id_type_notification'     => $typeId,
                'id_client'                => $clientId,
                'id_demande_reservation'   => $demandeId,
                'id_reservation'           => $reservationId,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to save notification record', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
        }
    }
}
