<?php

namespace App\Console\Commands;

use App\Models\DemandeReservation;
use App\Models\Notification;
use App\Models\Reservation;
use App\Services\Notifications\ReservationNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckStatusChangesCommand extends Command
{
    protected $signature = 'notifications:check-status-changes';

    protected $description = 'Poll for demande/reservation status changes made by admin and send notifications to users.';

    public function __construct(private readonly ReservationNotificationService $notificationService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $since = Carbon::now()->subMinutes(6); // 6 min window to avoid race conditions with 5-min schedule
        $this->info("Checking status changes since {$since->toDateTimeString()}");

        $demandeCount = $this->processDemandeChanges($since);
        $reservationCount = $this->processReservationChanges($since);

        $total = $demandeCount + $reservationCount;
        Log::info('Status change check complete', [
            'demande_notifications'     => $demandeCount,
            'reservation_notifications' => $reservationCount,
        ]);
        $this->info("Sent {$total} notification(s).");

        return Command::SUCCESS;
    }

    private function processDemandeChanges(Carbon $since): int
    {
        $count = 0;

        // Find demandes that were recently updated and are no longer "En Attente" (status != 1)
        $demandes = DemandeReservation::with(['client.user'])
            ->where('updated_at', '>=', $since)
            ->whereIn('id_status_demande', [
                ReservationNotificationService::STATUS_DEMANDE_CONFIRMEE,
                ReservationNotificationService::STATUS_DEMANDE_REFUSEE,
                ReservationNotificationService::STATUS_DEMANDE_ANNULEE,
            ])
            ->whereNotNull('id_client')
            ->get();

        foreach ($demandes as $demande) {
            $typeId = $this->mapDemandeStatusToNotificationType($demande->id_status_demande);
            if ($typeId === null) continue;

            // Check if we already sent this specific notification
            $alreadySent = Notification::where('id_demande_reservation', $demande->id_demande_reservation)
                ->where('id_type_notification', $typeId)
                ->exists();

            if ($alreadySent) continue;

            match ((int) $demande->id_status_demande) {
                ReservationNotificationService::STATUS_DEMANDE_CONFIRMEE => $this->notificationService->sendDemandeConfirmedNotification($demande),
                ReservationNotificationService::STATUS_DEMANDE_REFUSEE   => $this->notificationService->sendDemandeRefusedNotification($demande),
                ReservationNotificationService::STATUS_DEMANDE_ANNULEE   => $this->notificationService->sendDemandeCancelledByAdminNotification($demande),
            };

            $count++;
        }

        return $count;
    }

    private function processReservationChanges(Carbon $since): int
    {
        $count = 0;

        // Find reservations that were recently cancelled
        $reservations = Reservation::with(['client.user'])
            ->where('updated_at', '>=', $since)
            ->where('id_status_reservation', ReservationNotificationService::STATUS_RESERVATION_ANNULEE)
            ->whereNotNull('id_client')
            ->get();

        foreach ($reservations as $reservation) {
            $alreadySent = Notification::where('id_reservation', $reservation->id_reservation)
                ->where('id_type_notification', ReservationNotificationService::TYPE_RESERVATION_ANNULEE)
                ->exists();

            if ($alreadySent) continue;

            $this->notificationService->sendReservationCancelledNotification($reservation);
            $count++;
        }

        return $count;
    }

    private function mapDemandeStatusToNotificationType(int $statusId): ?int
    {
        return match ($statusId) {
            ReservationNotificationService::STATUS_DEMANDE_CONFIRMEE => ReservationNotificationService::TYPE_DEMANDE_CONFIRMEE,
            ReservationNotificationService::STATUS_DEMANDE_REFUSEE   => ReservationNotificationService::TYPE_DEMANDE_REFUSEE,
            ReservationNotificationService::STATUS_DEMANDE_ANNULEE   => ReservationNotificationService::TYPE_DEMANDE_ANNULEE_ADMIN,
            default => null,
        };
    }
}
