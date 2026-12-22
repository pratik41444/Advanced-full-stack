@extends('layouts.app')

@section('title', 'Overview')
@section('eyebrow', 'YOUR INSTITUTE, AT A GLANCE')
@section('heading', 'Good to have you here.')
@section('subheading', 'A clear view of the people and learning programs in your institute.')

@section('content')
    @guest
        <section class="rounded-lg bg-blue-600 p-5 text-white sm:p-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-blue-100">TRAINING INSTITUTE WORKSPACE</p>
                <h2 class="mt-2 text-2xl font-bold">Manage learning, together.</h2>
                <p>Sign in or create an account to manage courses and shared student records.</p>
            </div>
            <div class="mt-5 flex flex-wrap gap-3">
                <a class="rounded-md bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50" href="{{ route('register') }}">Register <span aria-hidden="true">→</span></a>
                <a class="rounded-md border border-blue-300 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('login') }}">Log in</a>
            </div>
            <span class="welcome-orbit orbit-one" aria-hidden="true"></span>
            <span class="welcome-orbit orbit-two" aria-hidden="true"></span>
        </section>
    @endguest

    @auth
    <section class="rounded-lg bg-blue-600 p-5 text-white sm:p-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-blue-100">THE WORKSHOP STARTS HERE</p>
            <h2 class="mt-2 text-2xl font-bold">Make room for better learning.</h2>
            <p>Keep student records and course details together, tidy, and easy to find.</p>
        </div>
        <div class="mt-5 flex flex-wrap gap-3">
            <a class="rounded-md bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50" href="{{ route('students.create') }}">Add a student <span aria-hidden="true">→</span></a>
            <a class="rounded-md border border-blue-300 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Create a course</a>
        </div>
        <span class="welcome-orbit orbit-one" aria-hidden="true"></span>
        <span class="welcome-orbit orbit-two" aria-hidden="true"></span>
    </section>

    <section class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3" aria-label="Institute totals">
        <article class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <div class="stat-card-top"><span class="stat-label">Total students</span><span class="stat-icon stat-icon-teal" aria-hidden="true">S</span></div>
            <p class="mt-3 text-3xl font-bold text-gray-950">{{ number_format($studentCount) }}</p>
            <a class="mt-3 block text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('students.index') }}">Browse student directory <span aria-hidden="true">↗</span></a>
        </article>
        <article class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-500">Courses offered</span><span class="grid h-9 w-9 place-items-center rounded-full bg-violet-100 text-violet-700" aria-hidden="true">C</span></div>
            <p class="mt-3 text-3xl font-bold text-gray-950">{{ number_format($courseCount) }}</p>
            <a class="mt-3 block text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.index') }}">Explore all courses <span aria-hidden="true">↗</span></a>
        </article>
        <article class="rounded-lg border border-blue-100 bg-blue-50 p-5">
            <span class="text-sm font-medium text-blue-700">A good next step</span>
            <p class="mt-2 font-bold text-gray-950">Build your course catalogue</p>
            <p class="mt-1 text-sm text-gray-600">Add the programs your students can join.</p>
            <a class="mt-3 block text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.create') }}">Add a course <span aria-hidden="true">→</span></a>
        </article>
    </section>

    <section class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <article class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex items-center justify-between">
                <div><p class="text-xs font-bold uppercase tracking-widest text-gray-400">PEOPLE</p><h2 class="mt-1 font-bold text-gray-950">Recently added students</h2></div>
                <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('students.index') }}">View all <span aria-hidden="true">→</span></a>
            </div>
            @forelse ($recentStudents as $student)
                <a class="flex items-center gap-3 rounded-md px-2 py-3 hover:bg-gray-50" href="{{ route('students.show', $student) }}">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-teal-100 font-bold text-teal-700">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                    <span class="min-w-0 flex-1"><strong class="block truncate">{{ $student->name }}</strong><small class="block truncate text-gray-500">{{ $student->email }}</small></span>
                    <span class="text-gray-400" aria-hidden="true">↗</span>
                </a>
            @empty
                <div class="rounded-md bg-gray-50 p-4 text-sm text-gray-600">
                    <p>No students yet. Add your first student to get started.</p>
                    <a class="text-link" href="{{ route('students.create') }}">Add a student <span aria-hidden="true">→</span></a>
                </div>
            @endforelse
        </article>

        <article class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex items-center justify-between">
                <div><p class="text-xs font-bold uppercase tracking-widest text-gray-400">LEARNING</p><h2 class="mt-1 font-bold text-gray-950">Course catalogue</h2></div>
                <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.index') }}">View all <span aria-hidden="true">→</span></a>
            </div>
            @forelse ($recentCourses as $course)
                <a class="flex items-center gap-3 rounded-md px-2 py-3 hover:bg-gray-50" href="{{ route('courses.show', $course) }}">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-violet-100 font-bold text-violet-700">{{ strtoupper(substr($course->name, 0, 1)) }}</span>
                    <span class="min-w-0 flex-1"><strong class="block truncate">{{ $course->name }}</strong><small class="block truncate text-gray-500">{{ $course->duration }} weeks · {{ $course->difficulty }}</small></span>
                    <span class="text-gray-400" aria-hidden="true">↗</span>
                </a>
            @empty
                <div class="empty-state compact-empty">
                    <p>Your catalogue is ready for its first course.</p>
                    <a class="text-link" href="{{ route('courses.create') }}">Create a course <span aria-hidden="true">→</span></a>
                </div>
            @endforelse
        </article>
    </section>
    @endauth
@endsection
