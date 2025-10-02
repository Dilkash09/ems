<!-- resources/views/waitlists/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">My Waitlists</h1>

    @if($waitlists->count() > 0)
        <div class="row">
            @foreach($waitlists as $waitlist)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $waitlist->event->title }}</h5>
                            <p class="card-text">
                                <strong>Position:</strong> #{{ $waitlist->position }}<br>
                                <strong>Date & Time:</strong> {{ $waitlist->event->date_time->format('F j, Y, g:i a') }}<br>
                                <strong>Location:</strong> {{ $waitlist->event->location }}<br>
                                <strong>Organiser:</strong> {{ $waitlist->event->organiser->name }}
                            </p>
                            <p class="card-text">
                                <small class="text-muted">
                                    Joined waitlist: {{ $waitlist->joined_at->format('F j, Y, g:i a') }}
                                </small>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <form action="{{ route('waitlist.leave', $waitlist->event) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Are you sure you want to leave this waitlist?')">
                                    Leave Waitlist
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            You are not on any waitlists.
        </div>
    @endif
</div>
@endsection