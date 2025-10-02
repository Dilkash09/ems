<!-- resources/views/components/navigation.blade.php -->
<nav>
    <div class="nav-container">
        <a href="{{ route('home') }}" class="logo">EventManager</a>
        
        <div class="nav-links">
            @auth
                <span>Welcome, {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->user_type) }})</span>
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>