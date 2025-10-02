<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Event Management System') }}</title>

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Event Management System') }}
                </a>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto">
                        <!-- Navigation items can be added here later -->
                    </ul>
                    




                    <!-- resources/views/layouts/app.blade.php -->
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

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>