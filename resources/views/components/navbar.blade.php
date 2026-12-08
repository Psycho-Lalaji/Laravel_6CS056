<nav>
    <a href="/">Home</a>

    @guest
        | <a href="/register">Register</a>
        | <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        | <a href="{{ route('courses.index') }}">Courses</a>
        | <a href="{{ route('students.index') }}">Students</a>
        |
        <form action="/logout" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>
<hr>
