@extends('layouts.app')

@section('title', 'Overview')
@section('eyebrow', 'YOUR INSTITUTE, AT A GLANCE')
@section('heading', 'Good to have you here.')
@section('subheading', 'A clear view of the people and learning programs in your institute.')

@section('content')
    @guest
        <section class="welcome-panel">
            <div>
                <p class="panel-kicker">TRAINING INSTITUTE WORKSPACE</p>
                <h2>Manage learning, together.</h2>
                <p>Sign in or create an account to manage courses and shared student records.</p>
            </div>
            <div class="welcome-actions">
                <a class="button button-light" href="{{ route('register') }}">Register <span aria-hidden="true">→</span></a>
                <a class="welcome-secondary" href="{{ route('login') }}">Log in</a>
            </div>
            <span class="welcome-orbit orbit-one" aria-hidden="true"></span>
            <span class="welcome-orbit orbit-two" aria-hidden="true"></span>
        </section>
    @endguest

    @auth
    <section class="welcome-panel">
        <div>
            <p class="panel-kicker">THE WORKSHOP STARTS HERE</p>
            <h2>Make room for better learning.</h2>
            <p>Keep student records and course details together, tidy, and easy to find.</p>
        </div>
        <div class="welcome-actions">
            <a class="button button-light" href="{{ route('students.create') }}">Add a student <span aria-hidden="true">→</span></a>
            <a class="welcome-secondary" href="{{ route('courses.create') }}">Create a course</a>
        </div>
        <span class="welcome-orbit orbit-one" aria-hidden="true"></span>
        <span class="welcome-orbit orbit-two" aria-hidden="true"></span>
    </section>

    <section class="stats-grid" aria-label="Institute totals">
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-label">Total students</span><span class="stat-icon stat-icon-teal" aria-hidden="true">S</span></div>
            <p class="stat-number">{{ number_format($studentCount) }}</p>
            <a class="stat-link" href="{{ route('students.index') }}">Browse student directory <span aria-hidden="true">↗</span></a>
        </article>
        <article class="stat-card">
            <div class="stat-card-top"><span class="stat-label">Courses offered</span><span class="stat-icon stat-icon-violet" aria-hidden="true">C</span></div>
            <p class="stat-number">{{ number_format($courseCount) }}</p>
            <a class="stat-link" href="{{ route('courses.index') }}">Explore all courses <span aria-hidden="true">↗</span></a>
        </article>
        <article class="stat-card stat-card-tip">
            <span class="stat-label">A good next step</span>
            <p class="tip-title">Build your course catalogue</p>
            <p class="tip-copy">Add the programs your students can join.</p>
            <a class="stat-link" href="{{ route('courses.create') }}">Add a course <span aria-hidden="true">→</span></a>
        </article>
    </section>

    <section class="dashboard-columns">
        <article class="content-card">
            <div class="section-heading">
                <div><p class="eyebrow">PEOPLE</p><h2>Recently added students</h2></div>
                <a class="text-link" href="{{ route('students.index') }}">View all <span aria-hidden="true">→</span></a>
            </div>
            @forelse ($recentStudents as $student)
                <a class="activity-row" href="{{ route('students.show', $student) }}">
                    <span class="avatar avatar-teal">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                    <span class="activity-copy"><strong>{{ $student->name }}</strong><small>{{ $student->email }}</small></span>
                    <span class="activity-arrow" aria-hidden="true">↗</span>
                </a>
            @empty
                <div class="empty-state compact-empty">
                    <p>No students yet. Add your first student to get started.</p>
                    <a class="text-link" href="{{ route('students.create') }}">Add a student <span aria-hidden="true">→</span></a>
                </div>
            @endforelse
        </article>

        <article class="content-card">
            <div class="section-heading">
                <div><p class="eyebrow">LEARNING</p><h2>Course catalogue</h2></div>
                <a class="text-link" href="{{ route('courses.index') }}">View all <span aria-hidden="true">→</span></a>
            </div>
            @forelse ($recentCourses as $course)
                <a class="activity-row" href="{{ route('courses.show', $course) }}">
                    <span class="avatar avatar-violet">{{ strtoupper(substr($course->name, 0, 1)) }}</span>
                    <span class="activity-copy"><strong>{{ $course->name }}</strong><small>{{ $course->duration }} weeks · {{ $course->difficulty }}</small></span>
                    <span class="activity-arrow" aria-hidden="true">↗</span>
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
