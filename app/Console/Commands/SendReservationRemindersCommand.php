<?php

namespace App\Console\Commands;

use App\Jobs\SendReservationReminderJob;
use App\Models\Reservation;
use App\Services\Notifications\ReservationNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Support\Facades\Log;

class SendReservationRemindersCommand extends Command
{
    protected $signature = 'reservations:send-reminders';

    protected $description = 'Dispatch reminder notifications for approved reservations happening tomorrow.';

    private const CHUNK_SIZE = 100;

    public function __construct(private readonly Dispatcher $dispatcher)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $tomorrow = Carbon::tomorrow();
        $this->info(sprintf('Scanning approved reservations for %s', $tomorrow->toDateString()));

        $query = Reservation::query()
            ->with(['client.user'])
            ->whereDate('date_reservation', $tomorrow)
            ->where('id_status_reservation', ReservationNotificationService::STATUS_APPROVED);

        $count = 0;

        $query->chunkById(self::CHUNK_SIZE, function ($reservations) use (&$count) {
            foreach ($reservations as $reservation) {
                $this->dispatcher->dispatch(new SendReservationReminderJob($reservation->id_reservation));
                $count++;
            }
        }, 'id_reservation');

        Log::info('Reservation reminder dispatch complete', [
            'date' => $tomorrow->toDateString(),
            'dispatched_jobs' => $count,
        ]);

        $this->info("Dispatched {$count} reminder jobs.");

        return Command::SUCCESS;
    }
}
