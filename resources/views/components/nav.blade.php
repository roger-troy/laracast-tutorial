    <div class="navbar bg-base-100 shadow-sm">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">IdeaHub</a>
        </div>
        <div class="navbar-center lg:flex">
            <ul class="menu menu-horizontal px-1">
            <li><a href="/ideas">Ideas</a></li>
            <li><a href="/contact">Contact Us</a></li>
            @can('view-admin')
                <li><a href="/admin">Admin</a></li>
            @endcan
            {{-- <li><a href="/form">Form</a></li> --}}
            {{-- <li><a href="/tasks">Tasks</a></li> --}}
            </ul>
        </div>
        <div class="navbar-end">
            @guest
                <a href="/register" class="btn btn-primary mx-2">Register</a>
                <a href="/login" class="btn btn-primary">Log In</a>
            @endguest
            @auth
                <form action="/logout" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-primary">Log Out</button>
                </form>
            @endauth
        </div>

    </div>
