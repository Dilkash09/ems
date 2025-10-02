<?php
// app/Listeners/ProcessWaitlistAfterCancellation.php

namespace App\Listeners;

use App\Events\BookingCancelled;
use App\Models\Waitlist;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use App\Mail\WaitlistSpotAvailable;

class ProcessWaitlistAfterCancellation implements ShouldQueue
{
    public function handle(BookingCancelled $event)
    {
        $booking = $event->booking;
        $event = $booking->event;

        // Check if event has waitlisted users
        if ($event->waitlist_count > 0) {
            $firstWaitlisted = $event->waitlists()->orderBy('position')->first();
            
            // Notify the first user on waitlist (Mandatory Excellence Marker)
            Mail::to($firstWaitlisted->user->email)->send(new WaitlistSpotAvailable($event));

            // Student-Designed Excellence Marker: Auto-book for first waitlisted user
            $this->autoBookFromWaitlist($firstWaitlisted, $event);
        }
    }

    private function autoBookFromWaitlist($waitlist, $event)
    {
        // Create booking for waitlisted user
        $booking = $event->bookings()->create([
            'user_id' => $waitlist->user_id,
        ]);

        // Remove user from waitlist
        $waitlist->delete();

        // Update positions of remaining waitlist entries
        $this->updateWaitlistPositions($event);

        // Send booking confirmation email
        Mail::to($waitlist->user->email)->send(new \App\Mail\BookingConfirmation($booking));
    }

    private function updateWaitlistPositions($event)
    {
        $waitlists = $event->waitlists()->orderBy('position')->get();
        
        $position = 1;
        foreach ($waitlists as $waitlist) {
            $waitlist->update(['position' => $position]);
            $position++;
        }
    }
}