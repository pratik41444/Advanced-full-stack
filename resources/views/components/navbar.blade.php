<aside class="sidebar" aria-label="Main navigation">
    <a class="brand" href="{{ route('dashboard') }}">
        <span class="brand-mark" aria-hidden="true">C</span>
        <span class="brand-copy">Training Institute<small>Institute workspace</small></span>
    </a>

    <div class="nav-group">
        <p class="nav-caption">Workspace</p>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
            <span class="nav-symbol" aria-hidden="true">01</span> Overview
        </a>
        @auth
            <a class="nav-link {{ request()->routeIs('students.*') ? 'is-active' : '' }}" href="{{ route('students.index') }}">
                <span class="nav-symbol" aria-hidden="true">02</span> Students
            </a>
            <a class="nav-link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}" href="{{ route('courses.index') }}">
                <span class="nav-symbol" aria-hidden="true">03</span> Courses
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link nav-link-button" type="submit">
                    <span class="nav-symbol" aria-hidden="true">↪</span> Log Out
                </button>
            </form>
        @endauth
        @guest
            <a class="nav-link {{ request()->routeIs('register') ? 'is-active' : '' }}" href="{{ route('register') }}">
                <span class="nav-symbol" aria-hidden="true">02</span> Register
            </a>
            <a class="nav-link {{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}">
                <span class="nav-symbol" aria-hidden="true">03</span> Login
            </a>
        @endguest
    </div>

    <div class="sidebar-note">
        <span class="status-dot" aria-hidden="true"></span>
        <div><strong>Workshop 4</strong><small>Shared institute workspace</small></div>
    </div>
</aside>
