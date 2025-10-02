<?php
// app/Events/BookingCancelled.php

namespace App\Events;

use App\Models\Booking; // Fix the import
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingCancelled
{
    use Dispatchable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking) // Fix the type hint
    {
        $this->booking = $booking;
    }
}