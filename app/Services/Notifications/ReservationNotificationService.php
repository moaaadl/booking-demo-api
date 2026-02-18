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
    // Statuts (correspondent aux seeders)
    public const STATUS_DEMANDE_EN_ATTENTE = 1;
    public const STATUS_DEMANDE_CONFIRMEE  = 2;
    public const STATUS_DEMANDE_REFUSEE    = 3;
    public const STATUS_DEMANDE_ANNULEE    = 4;

    public const STATUS_RESERVATION_CONFIRMEE = 2;
    public const STATUS_RESERVATION_REFUSEE   = 3;
    public const STATUS_RESERVATION_ANNULEE   = 4;

    // Types de Notification (correspondent aux seeders TypeNotificationsSeeder)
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

    // ─── 1. Nouvelle demande soumise par l'utilisateur ─────────────────
    public function sendNewDemandeNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $service = $demande->service->libelle_service ?? $demande->code_demande_reservation;
        $date    = optional($demande->date_demande_reservation)->format('d/m/Y');
        $start   = Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i');
        $end     = Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i');

        $titleFr = 'Demande soumise';
        $bodyFr  = "Votre demande de réservation {$service} pour le {$date} de {$start} à {$end} a été soumise avec succès.";

        $titleEn = 'Request submitted';
        $bodyEn  = "Your reservation request for {$service} on {$date} from {$start} to {$end} has been submitted successfully.";

        $this->dispatch($user, $titleFr, $bodyFr, $titleEn, $bodyEn, self::TYPE_NOUVELLE_DEMANDE, $demande->id_client, [
            'type' => 'nouvelle_demande',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 2. Demande confirmée par l'admin ──────────────────────────────
    public function sendDemandeConfirmedNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $service = $demande->service->libelle_service ?? $demande->code_demande_reservation;
        $date    = optional($demande->date_demande_reservation)->format('d/m/Y');
        $start   = Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i');
        $end     = Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i');

        $titleFr = 'Demande confirmée ✅';
        $bodyFr  = "Votre demande de réservation {$service} pour le {$date} de {$start} à {$end} a été confirmée.";

        $titleEn = 'Request confirmed ✅';
        $bodyEn  = "Your reservation request for {$service} on {$date} from {$start} to {$end} has been confirmed.";

        $this->dispatch($user, $titleFr, $bodyFr, $titleEn, $bodyEn, self::TYPE_DEMANDE_CONFIRMEE, $demande->id_client, [
            'type' => 'demande_confirmee',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 3. Demande refusée par l'admin ────────────────────────────────
    public function sendDemandeRefusedNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $service = $demande->service->libelle_service ?? $demande->code_demande_reservation;
        $date    = optional($demande->date_demande_reservation)->format('d/m/Y');
        $start   = Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i');
        $end     = Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i');

        $titleFr = 'Demande refusée ❌';
        $bodyFr  = "Votre demande de réservation {$service} pour le {$date} de {$start} à {$end} a été refusée.";

        $titleEn = 'Request refused ❌';
        $bodyEn  = "Your reservation request for {$service} on {$date} from {$start} to {$end} has been refused.";

        $this->dispatch($user, $titleFr, $bodyFr, $titleEn, $bodyEn, self::TYPE_DEMANDE_REFUSEE, $demande->id_client, [
            'type' => 'demande_refusee',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 4. Demande annulée par l'admin ────────────────────────────────
    public function sendDemandeCancelledByAdminNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $service = $demande->service->libelle_service ?? $demande->code_demande_reservation;
        $date    = optional($demande->date_demande_reservation)->format('d/m/Y');
        $start   = Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i');
        $end     = Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i');

        $titleFr = 'Demande annulée';
        $bodyFr  = "Votre demande de réservation {$service} pour le {$date} de {$start} à {$end} a été annulée par l'administration.";

        $titleEn = 'Request cancelled';
        $bodyEn  = "Your reservation request for {$service} on {$date} from {$start} to {$end} has been cancelled by the administration.";

        $this->dispatch($user, $titleFr, $bodyFr, $titleEn, $bodyEn, self::TYPE_DEMANDE_ANNULEE_ADMIN, $demande->id_client, [
            'type' => 'demande_annulee_admin',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 5. Demande annulée par l'utilisateur ──────────────────────────
    public function sendUserCancelledDemandeNotification(DemandeReservation $demande): void
    {
        $user = $demande->client?->user;
        if (!$user) return;

        $service = $demande->service->libelle_service ?? $demande->code_demande_reservation;
        $date    = optional($demande->date_demande_reservation)->format('d/m/Y');
        $start   = Carbon::parse($demande->horaire_debut_demande_reservation)->format('H:i');
        $end     = Carbon::parse($demande->horaire_fin_demande_reservation)->format('H:i');

        $titleFr = 'Demande annulée';
        $bodyFr  = "Vous avez annulé votre demande de réservation {$service} pour le {$date} de {$start} à {$end}.";

        $titleEn = 'Request cancelled';
        $bodyEn  = "You have cancelled your reservation request for {$service} on {$date} from {$start} to {$end}.";

        $this->dispatch($user, $titleFr, $bodyFr, $titleEn, $bodyEn, self::TYPE_DEMANDE_ANNULEE_CLIENT, $demande->id_client, [
            'type' => 'demande_annulee_client',
            'demande_id' => $demande->id_demande_reservation,
        ], $demande->id_demande_reservation, null);
    }

    // ─── 6. Réservation annulée (par admin) ────────────────────────────
    public function sendReservationCancelledNotification(Reservation $reservation): void
    {
        $user = $reservation->client?->user;
        if (!$user) return;

        $service = $reservation->service->libelle_service ?? $reservation->code_reservation;
        $date    = optional($reservation->date_reservation)->format('d/m/Y');

        $titleFr = 'Réservation annulée';
        $bodyFr  = "Votre réservation {$service} du {$date} a été annulée par l'administration.";

        $titleEn = 'Reservation cancelled';
        $bodyEn  = "Your reservation for {$service} on {$date} has been cancelled by the administration.";

        $this->dispatch($user, $titleFr, $bodyFr, $titleEn, $bodyEn, self::TYPE_RESERVATION_ANNULEE, $reservation->id_client, [
            'type' => 'reservation_annulee',
            'reservation_id' => $reservation->id_reservation,
        ], null, $reservation->id_reservation);
    }

    // ─── 7. Rappel de réservation (Service planifié) ───────────────────
    public function sendReminderNotification(Reservation $reservation): void
    {
        $user = $reservation->client?->user;
        if (!$user) return;

        $service = $reservation->service->libelle_service ?? $reservation->code_reservation;
        $time    = Carbon::parse($reservation->horaire_debut_reservation)->format('H:i');

        $titleFr = 'Rappel de réservation';
        $bodyFr  = "Rappel : vous avez une réservation {$service} demain à {$time}.";

        $titleEn = 'Reservation reminder';
        $bodyEn  = "Reminder: you have a reservation for {$service} tomorrow at {$time}.";

        $this->dispatch($user, $titleFr, $bodyFr, $titleEn, $bodyEn, self::TYPE_RAPPEL_RESERVATION, $reservation->id_client, [
            'type' => 'reservation_reminder',
            'reservation_id' => $reservation->id_reservation,
        ], null, $reservation->id_reservation);
    }

    // ─── Méthode d'envoi centralisée ───────────────────────────────────
    private function dispatch(
        $user,
        string $titleFr,
        string $bodyFr,
        string $titleEn,
        string $bodyEn,
        int $typeId,
        ?int $clientId,
        array $pushData,
        ?int $demandeId,
        ?int $reservationId
    ): void {
        // 1. Envoyer notification Push via Expo (multilingue supporté)
        try {
            $this->expoNotificationService->sendToUser($user, $titleFr, $bodyFr, $pushData, $titleEn, $bodyEn);
        } catch (\Throwable $e) {
            Log::error('Echec notification Push', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
        }

        // 2. Sauvegarder la notification en base (historique in-app)
        try {
            $now = Carbon::now();
            Notification::create([
                'titre_notification'       => $titleFr,
                'message_notification'     => $bodyFr,
                'titre_notification_en'    => $titleEn,
                'message_notification_en'  => $bodyEn,
                'date_notification'        => $now->toDateString(),
                'heure_notification'       => $now->toTimeString(),
                'est_lue_notification'     => false,
                'id_type_notification'     => $typeId,
                'id_client'                => $clientId,
                'id_demande_reservation'   => $demandeId,
                'id_reservation'           => $reservationId,
            ]);
        } catch (\Throwable $e) {
            Log::error('Echec enregistrement notification DB', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);
        }
    }
}
