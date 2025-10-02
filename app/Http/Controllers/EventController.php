<?php
// app/Http/Controllers/EventController.php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('date_time', '>', now())
                     ->orderBy('date_time')
                     ->paginate(8);

        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $availableSpots = $event->available_spots;
        $isUpcoming = $event->isUpcoming;
        
        return view('events.show', compact('event', 'availableSpots', 'isUpcoming'));
    }
}