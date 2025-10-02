<?php
// app/Http/Controllers/Organiser/EventController.php

namespace App\Http\Controllers\Organiser;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function dashboard()
    {
        $organiserId = auth()->id();
        
        // Raw SQL query for the report (as required)
        $eventsReport = DB::select("
            SELECT 
                e.id,
                e.title,
                e.date_time,
                e.capacity,
                COUNT(b.id) as bookings_count,
                (e.capacity - COUNT(b.id)) as remaining_spots
            FROM events e
            LEFT JOIN bookings b ON e.id = b.event_id
            WHERE e.organiser_id = ?
            GROUP BY e.id, e.title, e.date_time, e.capacity
            ORDER BY e.date_time
        ", [$organiserId]);

        return view('organiser.dashboard', compact('eventsReport'));
    }

    public function create()
    {
        return view('organiser.events.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'date_time' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Event::create([
            'organiser_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'location' => $request->location,
            'capacity' => $request->capacity,
        ]);

        return redirect()->route('organiser.dashboard')
            ->with('success', 'Event created successfully!');
    }

    public function edit(Event $event)
    {
        // Ensure the organiser owns this event
        if ($event->organiser_id !== auth()->id()) {
            return redirect()->route('organiser.dashboard')
                ->with('error', 'You can only edit your own events.');
        }

        return view('organiser.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        // Ensure the organiser owns this event
        if ($event->organiser_id !== auth()->id()) {
            return redirect()->route('organiser.dashboard')
                ->with('error', 'You can only update your own events.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'date_time' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'location' => $request->location,
            'capacity' => $request->capacity,
        ]);

        return redirect()->route('organiser.dashboard')
            ->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event)
    {
        // Ensure the organiser owns this event
        if ($event->organiser_id !== auth()->id()) {
            return redirect()->route('organiser.dashboard')
                ->with('error', 'You can only delete your own events.');
        }

        // Check if event has bookings
        if ($event->bookings()->count() > 0) {
            return redirect()->route('organiser.dashboard')
                ->with('error', 'Cannot delete event with active bookings.');
        }

        $event->delete();

        return redirect()->route('organiser.dashboard')
            ->with('success', 'Event deleted successfully!');
    }
}