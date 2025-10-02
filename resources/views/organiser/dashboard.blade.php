<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Organiser Dashboard - Event Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #fd7e14 0%, #fdb750 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .stats-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            height: 100%;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .event-table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .event-table th {
            background-color: #667eea;
            color: white;
            font-weight: 600;
            border: none;
        }
        .event-table td {
            vertical-align: middle;
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-weight: 500;
        }
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            border-radius: 6px;
            margin: 0 2px;
        }
        .capacity-bar {
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            background-color: #e9ecef;
            margin: 5px 0;
        }
        .capacity-fill {
            height: 100%;
            border-radius: 4px;
        }
        .quick-actions {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 1.5rem;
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
                        <a class="nav-link" href="{{ route('events.index') }}">All Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('organiser.dashboard') }}">Dashboard</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <span class="nav-link">Welcome, {{ Auth::user()->name }} (Organiser)</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Logout</button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4">Organiser Dashboard</h1>
                    <p class="lead mb-0">Manage your events and track bookings</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('organiser.events.create') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-plus-circle"></i> Create New Event
                    </a>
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

        <!-- Quick Stats -->
        @if(count($eventsReport) > 0)
            @php
                $totalEvents = count($eventsReport);
                $totalBookings = array_sum(array_column($eventsReport, 'bookings_count'));
                $totalCapacity = array_sum(array_column($eventsReport, 'capacity'));
                $upcomingEvents = array_filter($eventsReport, function($event) {
                    return \Carbon\Carbon::parse($event->date_time)->isFuture();
                });
                $totalUpcoming = count($upcomingEvents);
            @endphp
            
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <div class="stats-icon text-primary">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div class="stats-number">{{ $totalEvents }}</div>
                            <div class="stats-label">Total Events</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <div class="stats-icon text-success">
                                <i class="bi bi-ticket-perforated"></i>
                            </div>
                            <div class="stats-number">{{ $totalBookings }}</div>
                            <div class="stats-label">Total Bookings</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <div class="stats-icon text-info">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stats-number">{{ $totalCapacity }}</div>
                            <div class="stats-label">Total Capacity</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <div class="stats-icon text-warning">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="stats-number">{{ $totalUpcoming }}</div>
                            <div class="stats-label">Upcoming Events</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions -->
        <div class="quick-actions mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-0">Quick Actions</h4>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('organiser.events.create') }}" class="btn btn-primary me-2">
                        <i class="bi bi-plus-circle"></i> New Event
                    </a>
                    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-eye"></i> View All Events
                    </a>
                </div>
            </div>
        </div>

        <!-- Events Report -->
        <div class="card event-table">
            <div class="card-header bg-transparent">
                <h3 class="mb-0">My Events Report</h3>
                <p class="text-muted mb-0">Overview of all your events and their booking status</p>
            </div>
            <div class="card-body p-0">
                @if(count($eventsReport) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Event Title</th>
                                    <th>Date & Time</th>
                                    <th>Capacity</th>
                                    <th>Bookings</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($eventsReport as $event)
                                    @php
                                        $bookingPercentage = $event->capacity > 0 ? 
                                            ($event->bookings_count / $event->capacity) * 100 : 0;
                                        $statusClass = $event->remaining_spots <= 0 ? 'bg-warning' : 
                                            ($bookingPercentage >= 80 ? 'bg-info' : 'bg-success');
                                        $statusText = $event->remaining_spots <= 0 ? 'Full' : 
                                            ($bookingPercentage >= 80 ? 'Filling Fast' : 'Available');
                                        $isUpcoming = \Carbon\Carbon::parse($event->date_time)->isFuture();
                                    @endphp
                                    
                                    <tr>
                                        <td>
                                            <strong>{{ $event->title }}</strong>
                                            @if(!$isUpcoming)
                                                <span class="badge bg-secondary ms-1">Past</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($event->date_time)->format('M j, Y g:i A') }}</td>
                                        <td>{{ $event->capacity }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2">{{ $event->bookings_count }}/{{ $event->capacity }}</span>
                                                <div class="capacity-bar" style="width: 60px;">
                                                    <div class="capacity-fill {{ $statusClass }}" 
                                                         style="width: {{ $bookingPercentage }}%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $statusClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('events.show', $event->id) }}" 
                                                   class="btn btn-action btn-info" 
                                                   title="View Event">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('organiser.events.edit', $event->id) }}" 
                                                   class="btn btn-action btn-secondary"
                                                   title="Edit Event">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @if($event->bookings_count == 0)
                                                    <form action="{{ route('organiser.events.destroy', $event->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-action btn-danger"
                                                                title="Delete Event"
                                                                onclick="return confirm('Are you sure you want to delete this event?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-action btn-danger disabled"
                                                            title="Cannot delete - has bookings">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                                @if($event->remaining_spots <= 0 && $isUpcoming)
                                                    <a href="{{ route('organiser.waitlist.manage', $event->id) }}" 
                                                       class="btn btn-action btn-warning"
                                                       title="Manage Waitlist">
                                                        <i class="bi bi-clock-history"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x" style="font-size: 3rem; color: #dee2e6;"></i>
                        <h4 class="mt-3">You haven't created any events yet</h4>
                        <p class="text-muted">Get started by creating your first event</p>
                        <a href="{{ route('organiser.events.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle"></i> Create Your First Event
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Export Options -->
        @if(count($eventsReport) > 0)
            <div class="mt-4 text-end">
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" 
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-download"></i> Export Report
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">PDF</a></li>
                        <li><a class="dropdown-item" href="#">CSV</a></li>
                        <li><a class="dropdown-item" href="#">Excel</a></li>
                    </ul>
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