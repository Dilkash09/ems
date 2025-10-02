<!-- resources/views/organiser/waitlist-manage.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Waitlist Management: {{ $event->title }}</h1>
        <a href="{{ route('organiser.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Waitlisted Attendees ({{ $waitlists->count() }})</h2>
        </div>
        <div class="card-body">
            @if($waitlists->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Attendee Name</th>
                                <th>Email</th>
                                <th>Joined Waitlist</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($waitlists as $waitlist)
                                <tr>
                                    <td>#{{ $waitlist->position }}</td>
                                    <td>{{ $waitlist->user->name }}</td>
                                    <td>{{ $waitlist->user->email }}</td>
                                    <td>{{ $waitlist->joined_at->format('F j, Y, g:i a') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    No attendees on the waitlist for this event.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection