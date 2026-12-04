<nav style="display: flex; width:100%; justify-content:space-between; align-items:center; padding:15px 0;">
    <a href="{{ route('home') }}">Student Course App</a>

    <div style="display:flex; gap:20px; align-items:center;">

        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>

            <span>Welcome, {{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth

    </div>
</nav>
