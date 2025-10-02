<?php
// app/Mail/WaitlistSpotAvailable.php

namespace App\Mail;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WaitlistSpotAvailable extends Mailable
{
    use Queueable, SerializesModels;

    public $event;

    public function __construct(Event $event)
    {
        $this->event = $event;
    }

    public function build()
    {
        return $this->subject('A spot is available for: ' . $this->event->title)
                    ->view('emails.waitlist-spot-available');
    }
}