<?php

namespace App\Providers;

use App\Events\ReservationApproved;
use App\Listeners\SendReservationApprovedNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ReservationApproved::class => [
            SendReservationApprovedNotification::class,
        ],
    ];

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
