<?php
// app/Providers/EventServiceProvider.php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\BookingCancelled;
use App\Listeners\ProcessWaitlistAfterCancellation;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        BookingCancelled::class => [
            ProcessWaitlistAfterCancellation::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}