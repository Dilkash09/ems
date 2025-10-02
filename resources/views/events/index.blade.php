<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Upcoming Events - Event Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .event-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }
        .event-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .card-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .card-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .card-title a:hover {
            color: #667eea;
        }
        .event-meta {
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        .event-meta i {
            width: 20px;
            margin-right: 8px;
            color: #667eea;
        }
        .capacity-badge {
            font-size: 0.85rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        /* Improved Pagination Styles */
        .pagination-container {
            margin-top: 3rem;
        }
        .custom-pagination {
            display: flex;
            justify-content: center;
            padding-left: 0;
            list-style: none;
            border-radius: 0.375rem;
        }
        .custom-pagination .page-item {
            margin: 0 0.2rem;
        }
        .custom-pagination .page-link {
            position: relative;
            display: block;
            padding: 0.5rem 0.9rem;
            margin-left: -1px;
            line-height: 1.25;
            color: #667eea;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            transition: all 0.3s ease;
            min-width: 42px;
            text-align: center;
        }
        .custom-pagination .page-link:hover {
            z-index: 2;
            color: #5a67d8;
            text-decoration: none;
            background-color: #f8f9fa;
            border-color: #dee2e6;
            transform: translateY(-2px);
        }
        .custom-pagination .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
        }
        .custom-pagination .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            cursor: auto;
            background-color: #fff;
            border-color: #dee2e6;
            opacity: 0.6;
        }
        .custom-pagination .page-link .bi {
            font-size: 0.9rem;
            vertical-align: middle;
        }
        .pagination-info {
            text-align: center;
            margin-top: 1rem;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .status-indicator {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 500;
        }
        .organiser-badge {
            background-color: #f8f9fa;
            color: #6c757d;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
            margin-top: 0.5rem;
        }
        .capacity-meter {
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            margin: 10px 0;
        }
        .search-filter {
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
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
                        <a class="nav-link active" href="{{ route('events.index') }}">All Events</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <span class="nav-link">Welcome, {{ Auth::user()->name }}</span>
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
                    <h1 class="display-4">Upcoming Events</h1>
                    <p class="lead mb-0">Discover and book your next experience</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-light text-dark fs-6">
                        {{ $events->total() }} events found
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

        <!-- Search and Filter Section -->
        <div class="search-filter">
            <div class="row">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search events...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option selected>Sort by: Date</option>
                        <option>Sort by: Name</option>
                        <option>Sort by: Capacity</option>
                    </select>
                </div>
            </div>
        </div>

        @if($events->count() > 0)
            <div class="row">
                @foreach($events as $event)
                    @php
                        $availableSpots = $event->available_spots;
                        $bookingPercentage = ($event->capacity - $availableSpots) / $event->capacity * 100;
                        $statusClass = $availableSpots <= 0 ? 'bg-warning' : ($bookingPercentage >= 80 ? 'bg-info' : 'bg-success');
                        $statusText = $availableSpots <= 0 ? 'Waitlist Only' : ($bookingPercentage >= 80 ? 'Filling Fast' : 'Available');
                    @endphp
                    
                    <div class="col-lg-6 col-xl-4 mb-4">
                        <div class="card event-card">
                            <span class="status-indicator {{ $statusClass }}">{{ $statusText }}</span>
                            
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('events.show', $event->id) }}">
                                        {{ $event->title }}
                                    </a>
                                </h5>
                                
                                <div class="event-meta">
                                    <div class="mb-2">
                                        <i class="bi bi-calendar-event"></i>
                                        {{ $event->date_time->format('l, F j, Y') }}
                                    </div>
                                    <div class="mb-2">
                                        <i class="bi bi-clock"></i>
                                        {{ $event->date_time->format('g:i A') }}
                                    </div>
                                    <div class="mb-2">
                                        <i class="bi bi-geo-alt"></i>
                                        {{ $event->location }}
                                    </div>
                                </div>
                                
                                <div class="organiser-badge">
                                    <i class="bi bi-person-circle"></i> Organised by: {{ $event->organiser->name }}
                                </div>
                                
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-muted">Spots filled</small>
                                        <small class="text-muted">{{ $event->capacity - $availableSpots }}/{{ $event->capacity }}</small>
                                    </div>
                                    <div class="progress capacity-meter">
                                        <div class="progress-bar {{ $statusClass }}" 
                                             role="progressbar" 
                                             style="width: {{ $bookingPercentage }}%"
                                             aria-valuenow="{{ $bookingPercentage }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <span class="capacity-badge {{ $availableSpots <= 0 ? 'bg-warning text-dark' : 'bg-light text-dark' }}">
                                            <i class="bi bi-people"></i> 
                                            {{ $availableSpots }} spots available
                                        </span>
                                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-outline-primary">
                                            View Details <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Improved Pagination -->
            <div class="pagination-container">
                <nav aria-label="Events pagination">
                    <ul class="custom-pagination">
                        <!-- Previous Page Link -->
                        @if ($events->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="bi bi-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $events->previousPageUrl() }}" rel="prev">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        <!-- Pagination Elements -->
                        @foreach ($events->getUrlRange(1, $events->lastPage()) as $page => $url)
                            @if ($page == $events->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        <!-- Next Page Link -->
                        @if ($events->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $events->nextPageUrl() }}" rel="next">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
                
                <div class="pagination-info">
                    Showing {{ $events->firstItem() }} to {{ $events->lastItem() }} of {{ $events->total() }} events
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="py-5">
                    <i class="bi bi-calendar-x" style="font-size: 4rem; color: #dee2e6;"></i>
                    <h3 class="mt-3">No upcoming events found</h3>
                    <p class="text-muted">Check back later for new events or try adjusting your search.</p>
                    @auth
                        @if(Auth::user()->isOrganiser())
                            <a href="{{ route('organiser.events.create') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-plus-circle"></i> Create New Event
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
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