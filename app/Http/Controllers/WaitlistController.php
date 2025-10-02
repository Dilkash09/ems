<?php
// app/Http/Controllers/WaitlistController.php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Waitlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WaitlistController extends Controller
{
    public function join(Event $event)
    {
        // Check if user is authenticated and is an attendee
        if (!Auth::check() || !Auth::user()->isAttendee()) {
            return redirect()->route('login')->with('error', 'Please login as an attendee to join waitlists.');
        }

        // Check if event is full
        if (!$event->isFull) {
            return back()->with('error', 'Waitlist is only available for full events.');
        }

        // Check if event is upcoming
        if (!$event->isUpcoming) {
            return back()->with('error', 'Cannot join waitlist for past events.');
        }

        // Check if user already booked this event
        if ($event->isBookedBy(Auth::user())) {
            return back()->with('error', 'You have already booked this event.');
        }

        // Check if user already on waitlist
        if ($event->isWaitlistedBy(Auth::user())) {
            return back()->with('error', 'You are already on the waitlist for this event.');
        }

        // Add user to waitlist
        Waitlist::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'position' => $event->getNextWaitlistPosition(),
            'joined_at' => now(),
        ]);

        return back()->with('success', 'You have been added to the waitlist!');
    }

    public function leave(Event $event)
    {
        // Find and remove the waitlist entry
        $waitlist = Waitlist::where('event_id', $event->id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

        $waitlist->delete();

        // Update positions of remaining waitlist entries
        $this->updateWaitlistPositions($event);

        return back()->with('success', 'You have been removed from the waitlist.');
    }

    public function index()
    {
        $waitlists = Auth::user()->waitlists()->with('event')->get();
        
        return view('waitlists.index', compact('waitlists'));
    }

    public function manage(Event $event)
    {
        // Ensure the organiser owns this event
        if ($event->organiser_id !== Auth::id()) {
            return redirect()->route('organiser.dashboard')
                ->with('error', 'You can only view waitlists for your own events.');
        }

        $waitlists = $event->waitlists()->with('user')->get();
        
        return view('organiser.waitlist-manage', compact('event', 'waitlists'));
    }

    private function updateWaitlistPositions(Event $event)
    {
        $waitlists = $event->waitlists()->orderBy('position')->get();
        
        $position = 1;
        foreach ($waitlists as $waitlist) {
            $waitlist->update(['position' => $position]);
            $position++;
        }
    }
}