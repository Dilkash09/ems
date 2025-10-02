<?php
// app/Http/Controllers/BookingController.php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\BookingCancelled;

class BookingController extends Controller
{
    public function store(Event $event)
    {
        // Check if user is authenticated and is an attendee
        if (!Auth::check() || !Auth::user()->isAttendee()) {
            return redirect()->route('login')->with('error', 'Please login as an attendee to book events.');
        }

        // Check if event is upcoming
        if (!$event->isUpcoming) {
            return back()->with('error', 'This event has already occurred.');
        }

        // Check if event is full
        if ($event->isFull) {
            return back()->with('error', 'This event is fully booked.');
        }

        // Check if user already booked this event
        if ($event->isBookedBy(Auth::user())) {
            return back()->with('error', 'You have already booked this event.');
        }

        // Create the booking
        Booking::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Event booked successfully!');
    }

    public function destroy(Booking $booking)
    {
        // Ensure the user owns this booking
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'You can only cancel your own bookings.');
        }

        $event = $booking->event;
        $booking->delete();

        // Trigger event for waitlist processing (Mandatory Excellence Marker)
        event(new BookingCancelled($booking));

        return back()->with('success', 'Booking cancelled successfully!');
    }

    // Alternative method if you want to delete by event
    public function destroyByEvent(Event $event)
{
    // Find the booking for this event and user
    $booking = Booking::where('event_id', $event->id)
                     ->where('user_id', Auth::id())
                     ->firstOrFail();

    // Ensure the user owns this booking
    if ($booking->user_id !== Auth::id()) {
        return back()->with('error', 'You can only cancel your own bookings.');
    }

    $booking->delete();

    // Trigger event for waitlist processing
    event(new BookingCancelled($booking));

    return back()->with('success', 'Booking cancelled successfully!');
}
}