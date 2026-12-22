<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-900">
    <div class="min-h-screen md:flex">
        @include('components.navbar')
        <div class="flex min-h-screen flex-1 flex-col md:ml-64">
            <header class="flex min-h-14 items-center justify-between px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 sm:px-6 lg:px-8">
                <span>TRAINING INSTITUTE <span class="px-2 text-gray-300">/</span> MANAGEMENT</span>
                <span class="hidden text-sm font-medium normal-case tracking-normal text-gray-600 sm:block">
                    @auth
                        {{ auth()->user()->name }} ·
                    @endauth
                    {{ now()->format('D, M j') }}
                </span>
            </header>
            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
                @include('components.alert')
                <header class="mb-6">
                    <p class="mb-1 text-xs font-bold uppercase tracking-widest text-blue-600">@yield('eyebrow', 'INSTITUTE WORKSPACE')</p>
                    <h1 class="text-2xl font-bold text-gray-950 sm:text-3xl">@yield('heading', 'Overview')</h1>
                    @hasSection('subheading')
                        <p class="mt-2 max-w-2xl text-sm text-gray-500">@yield('subheading')</p>
                    @endif
                </header>
                @yield('content')
            </main>
            @include('components.footer')
        </div>
    </div>
</body>
</html>
