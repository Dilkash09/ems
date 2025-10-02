<?php
// app/Http/Controllers/AttendeeController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendeeController extends Controller
{
   public function myBookings()
    {
        $bookings = Auth::user()->bookings()->with('event')->get();
        
        return view('attendees.bookings', compact('bookings'));
    }
}