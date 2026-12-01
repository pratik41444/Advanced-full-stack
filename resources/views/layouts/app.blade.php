<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-frame">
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
                <a class="nav-link {{ request()->routeIs('students.*') ? 'is-active' : '' }}" href="{{ route('students.index') }}">
                    <span class="nav-symbol" aria-hidden="true">02</span> Students
                </a>
                <a class="nav-link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}" href="{{ route('courses.index') }}">
                    <span class="nav-symbol" aria-hidden="true">03</span> Courses
                </a>
            </div>

            <div class="sidebar-note">
                <span class="status-dot" aria-hidden="true"></span>
                <div><strong>Workshop 01</strong><small>Student & course records</small></div>
            </div>
        </aside>

        <div class="main-column">
            <header class="topbar">
                <span>TRAINING INSTITUTE <span class="topbar-divider">/</span> MANAGEMENT</span>
                <span class="topbar-date">{{ now()->format('D, M j') }}</span>
            </header>

            <main class="main-content">
                @if (session('success'))
                    <div class="flash-message" role="status">
                        <span class="flash-check" aria-hidden="true">✓</span>
                        {{ session('success') }}
                    </div>
                @endif

                <header class="page-heading">
                    <p class="eyebrow">@yield('eyebrow', 'INSTITUTE WORKSPACE')</p>
                    <h1>@yield('heading', 'Overview')</h1>
                    @hasSection('subheading')
                        <p class="page-subheading">@yield('subheading')</p>
                    @endif
                </header>

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
