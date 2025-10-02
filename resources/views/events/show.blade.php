<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $event->title }} - Event Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .event-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .booking-btn {
            font-size: 1.2rem;
            padding: 0.75rem 2rem;
        }
        .event-detail-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .detail-label {
            font-weight: 600;
            color: #6c757d;
        }
        .capacity-meter {
            height: 25px;
            border-radius: 12px;
            overflow: hidden;
        }
        .organiser-badge {
            background: linear-gradient(135deg, #fd7e14 0%, #fdb750 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: inline-block;
        }
        .waitlist-section {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Event Management System</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('events.index') }}">All Events</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <span class="nav-link">Welcome, {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->user_type) }})</span>
                        </li>
                        @if(Auth::user()->isAttendee())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('attendee.bookings') }}">My Bookings</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('waitlist.index') }}">My Waitlists</a>
                            </li>
                        @endif
                        @if(Auth::user()->isOrganiser())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('organiser.dashboard') }}">Dashboard</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="event-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4">{{ $event->title }}</h1>
                    <p class="lead mb-0">
                        <i class="bi bi-calendar-event"></i> 
                        {{ $event->date_time->format('l, F j, Y') }}
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-clock"></i> 
                        {{ $event->date_time->format('g:i A') }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="organiser-badge">
                        <i class="bi bi-person-circle"></i> Organised by: {{ $event->organiser->name }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Debug information - remove after testing -->
        <div class="alert alert-info mt-3">
            <strong>Debug Info:</strong><br>
            Available Spots: {{ $availableSpots }}<br>
            Is Upcoming: {{ $isUpcoming ? 'Yes' : 'No' }}<br>
            Is Full: {{ $availableSpots <= 0 ? 'Yes' : 'No' }}<br>
            Is Authenticated: {{ auth()->check() ? 'Yes' : 'No' }}<br>
            @auth
            User Type: {{ auth()->user()->user_type }}<br>
            Is Attendee: {{ auth()->user()->isAttendee() ? 'Yes' : 'No' }}<br>
            Is Waitlisted: {{ $event->isWaitlistedBy(auth()->user()) ? 'Yes' : 'No' }}<br>
            @endauth
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="event-detail-card card">
                    <div class="card-body">
                        <h3 class="card-title">Event Details</h3>
                        
                        <div class="mb-4">
                            <h5 class="detail-label">Description</h5>
                            <p class="card-text">{{ $event->description ?? 'No description provided for this event.' }}</p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="detail-label"><i class="bi bi-geo-alt"></i> Location</h5>
                                <p class="card-text">{{ $event->location }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="detail-label"><i class="bi bi-people"></i> Capacity</h5>
                                <p class="card-text">{{ $event->capacity }} people</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="detail-label">Availability</h5>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 me-3">
                                    <div class="progress capacity-meter">
                                        @php
                                            $bookingPercentage = ($event->capacity - $availableSpots) / $event->capacity * 100;
                                            $progressClass = $bookingPercentage >= 90 ? 'bg-danger' : ($bookingPercentage >= 75 ? 'bg-warning' : 'bg-success');
                                        @endphp
                                        <div class="progress-bar {{ $progressClass }}" 
                                             role="progressbar" 
                                             style="width: {{ $bookingPercentage }}%"
                                             aria-valuenow="{{ $bookingPercentage }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <strong>{{ $availableSpots }}</strong> of <strong>{{ $event->capacity }}</strong> spots available
                                </div>
                            </div>
                        </div>

                        <!-- Booking Actions -->
                        @auth
                            @if(auth()->user()->isAttendee())
                                @if($isUpcoming)
                                    @if($availableSpots > 0)
                                        @if(!$event->isBookedBy(auth()->user()))
                                            <div class="text-center mt-4">
                                                <form action="{{ route('bookings.store', $event) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary btn-lg booking-btn">
                                                        <i class="bi bi-ticket-perforated"></i> Book Now
                                                    </button>
                                                </form>
                                                <p class="text-muted mt-2">Secure your spot at this event</p>
                                            </div>
                                        @else
                                            <div class="alert alert-success mt-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-check-circle-fill me-2"></i>
                                                    <span>You have successfully booked this event!</span>
                                                </div>
                                                @php
                                                    $userBooking = $event->bookings()->where('user_id', auth()->id())->first();
                                                @endphp
                                                <form action="{{ route('bookings.destroy', $userBooking) }}" method="POST" class="mt-2">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                            onclick="return confirm('Are you sure you want to cancel your booking?')">
                                                        <i class="bi bi-x-circle"></i> Cancel Booking
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @else
                                        <!-- Event is full - Show waitlist options -->
                                        <div class="alert alert-warning mt-4 waitlist-section p-3 rounded">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                                                <h5 class="mb-0">This event is fully booked</h5>
                                            </div>
                                            
                                            @if(!$event->isWaitlistedBy(auth()->user()))
                                                <p class="mb-3">Join the waitlist to be notified if a spot becomes available.</p>
                                                <form action="{{ route('waitlist.join', $event) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-warning">
                                                        <i class="bi bi-clock-history"></i> Join Waitlist
                                                    </button>
                                                </form>
                                            @else
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <i class="bi bi-clock-fill me-2"></i>
                                                        <span>You're on the waitlist for this event</span>
                                                    </div>
                                                    <form action="{{ route('waitlist.leave', $event) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                                onclick="return confirm('Are you sure you want to leave the waitlist?')">
                                                            Leave Waitlist
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-info mt-4">
                                        <i class="bi bi-info-circle"></i> This event has already occurred.
                                    </div>
                                @endif
                            @endif

                            <!-- Organiser Actions -->
                            @if(auth()->user()->isOrganiser() && auth()->user()->id === $event->organiser_id)
                                <div class="mt-4 p-3 bg-light rounded">
                                    <h5 class="detail-label">Organiser Controls</h5>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('organiser.events.edit', $event) }}" class="btn btn-warning">
                                            <i class="bi bi-pencil"></i> Edit Event
                                        </a>
                                        <form action="{{ route('organiser.events.destroy', $event) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" 
                                                    onclick="return confirm('Are you sure you want to delete this event? This action cannot be undone.')">
                                                <i class="bi bi-trash"></i> Delete Event
                                            </button>
                                        </form>
                                        <a href="{{ route('organiser.waitlist.manage', $event) }}" class="btn btn-info">
                                            <i class="bi bi-list-check"></i> View Waitlist
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="alert alert-info mt-4">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <div>
                                        Please <a href="{{ route('login') }}" class="alert-link">login</a> as an attendee to book this event.
                                        Don't have an account? <a href="{{ route('register') }}" class="alert-link">Register here</a>.
                                    </div>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Event Summary Card -->
                <div class="event-detail-card card">
                    <div class="card-body">
                        <h5 class="card-title">Event Summary</h5>
                        <div class="mb-3">
                            <strong>Date:</strong><br>
                            {{ $event->date_time->format('l, F j, Y') }}
                        </div>
                        <div class="mb-3">
                            <strong>Time:</strong><br>
                            {{ $event->date_time->format('g:i A') }}
                        </div>
                        <div class="mb-3">
                            <strong>Location:</strong><br>
                            {{ $event->location }}
                        </div>
                        <div class="mb-3">
                            <strong>Organiser:</strong><br>
                            {{ $event->organiser->name }}
                        </div>
                        <div class="mb-3">
                            <strong>Available Spots:</strong><br>
                            {{ $availableSpots }} / {{ $event->capacity }}
                        </div>
                        <div>
                            <strong>Status:</strong><br>
                            @if($isUpcoming)
                                @if($availableSpots > 0)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-warning">Waitlist Only</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">Completed</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="event-detail-card card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Quick Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Events
                            </a>
                            @auth
                                @if(auth()->user()->isAttendee())
                                    <a href="{{ route('attendee.bookings') }}" class="btn btn-outline-primary">
                                        <i class="bi bi-list-check"></i> View My Bookings
                                    </a>
                                    <a href="{{ route('waitlist.index') }}" class="btn btn-outline-warning">
                                        <i class="bi bi-clock-history"></i> View My Waitlists
                                    </a>
                                @endif
                                @if(auth()->user()->isOrganiser() && auth()->user()->id === $event->organiser_id)
                                    <a href="{{ route('organiser.dashboard') }}" class="btn btn-outline-info">
                                        <i class="bi bi-speedometer2"></i> Organiser Dashboard
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <script>
        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>