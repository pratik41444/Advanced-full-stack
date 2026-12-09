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
        @include('components.navbar')

        <div class="main-column">
            <header class="topbar">
                <span>TRAINING INSTITUTE <span class="topbar-divider">/</span> MANAGEMENT</span>
                <span class="topbar-date">
                    @auth
                        {{ auth()->user()->name }} ·
                    @endauth
                    {{ now()->format('D, M j') }}
                </span>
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
