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

    protected $description = 'Send reminder notifications for confirmed reservations happening tomorrow.';

    public function __construct(private readonly ReservationNotificationService $notificationService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $tomorrow = Carbon::tomorrow();
        $this->info(sprintf('Scanning confirmed reservations for %s', $tomorrow->toDateString()));

        $reservations = Reservation::with(['client.user'])
            ->whereDate('date_reservation', $tomorrow)
            ->where('id_status_reservation', ReservationNotificationService::STATUS_RESERVATION_CONFIRMEE)
            ->get();

        $count = 0;

        foreach ($reservations as $reservation) {
            // Deduplication: skip if we already sent a reminder
            $alreadySent = Notification::where('id_reservation', $reservation->id_reservation)
                ->where('id_type_notification', ReservationNotificationService::TYPE_RAPPEL_RESERVATION)
                ->exists();

            if ($alreadySent) {
                $this->info("Skipping reservation #{$reservation->id_reservation} — reminder already sent.");
                continue;
            }

            $this->notificationService->sendReminderNotification($reservation);
            $count++;
        }

        Log::info('Reservation reminder dispatch complete', [
            'date'  => $tomorrow->toDateString(),
            'sent'  => $count,
        ]);

        $this->info("Sent {$count} reminder(s).");

        return Command::SUCCESS;
    }
}
