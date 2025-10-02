<!-- resources/views/attendees/bookings.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">My Bookings</h1>

    @if($bookings->count() > 0)
        <div class="row">
            @foreach($bookings as $booking)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $booking->event->title }}</h5>
                            <p class="card-text">
                                <strong>Date & Time:</strong> {{ $booking->event->date_time->format('F j, Y, g:i a') }}<br>
                                <strong>Location:</strong> {{ $booking->event->location }}<br>
                                <strong>Organiser:</strong> {{ $booking->event->organiser->name }}
                            </p>
                            <p class="card-text">
                                <small class="text-muted">
                                    Booked on: {{ $booking->created_at->format('F j, Y, g:i a') }}
                                </small>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
    <form action="{{ route('bookings.destroy', $booking) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" 
                onclick="return confirm('Are you sure you want to cancel this booking?')">
            Cancel Booking
        </button>
    </form>
</div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            You haven't booked any events yet.
            <a href="{{ route('events.index') }}" class="alert-link">Browse events</a>
        </div>
    @endif
</div>
@endsection