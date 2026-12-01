@extends('layouts.app')

@section('title', 'Courses')
@section('eyebrow', 'LEARNING CATALOGUE')
@section('heading', 'Courses')
@section('subheading', 'Shape your course catalogue and keep every program up to date.')

@section('content')
    <section class="content-card">
        <div class="list-toolbar">
            <form class="filter-form course-filter-form" action="{{ route('courses.index') }}" method="GET" role="search">
                <label class="sr-only" for="course-search">Search courses</label>
                <input id="course-search" class="input search-input" type="search" name="search" value="{{ request('search') }}" placeholder="Search courses">
                <label class="sr-only" for="course-difficulty">Filter by difficulty</label>
                <select id="course-difficulty" class="input filter-select" name="difficulty">
                    <option value="">All levels</option>
                    @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                        <option value="{{ $difficulty }}" @selected(request('difficulty') === $difficulty)>{{ $difficulty }}</option>
                    @endforeach
                </select>
                <label class="sr-only" for="course-status">Filter by status</label>
                <select id="course-status" class="input filter-select" name="status">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                <button class="button button-outline" type="submit">Apply</button>
                @if (request()->hasAny(['search', 'difficulty', 'status']))
                    <a class="text-link clear-link" href="{{ route('courses.index') }}">Clear</a>
                @endif
            </form>
            <a class="button button-primary" href="{{ route('courses.create') }}"><span aria-hidden="true">+</span> Add course</a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th scope="col">Course</th><th scope="col">Duration</th><th scope="col">Fee</th><th scope="col">Level</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Actions</span></th></tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <a class="course-cell" href="{{ route('courses.show', $course) }}">
                                    <span class="avatar avatar-violet">{{ mb_strtoupper(mb_substr($course->name, 0, 1)) }}</span>
                                    <span><strong>{{ $course->name }}</strong><small>{{ \Illuminate\Support\Str::limit($course->description, 58) }}</small></span>
                                </a>
                            </td>
                            <td>{{ $course->duration }} weeks</td>
                            <td class="fee-cell">{{ number_format((float) $course->fee, 2) }}</td>
                            <td><span class="tag tag-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span></td>
                            <td><span class="status-pill {{ $course->is_active ? 'status-active' : 'status-inactive' }}"><span aria-hidden="true"></span>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="table-actions">
                                <a class="row-action" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="row-action" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Remove this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="row-action row-action-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><span class="empty-mark" aria-hidden="true">C</span><strong>No courses found</strong><p>{{ request()->hasAny(['search', 'difficulty', 'status']) ? 'Try another search or clear the filters.' : 'Add your first course to start building the catalogue.' }}</p>@unless (request()->hasAny(['search', 'difficulty', 'status']))<a class="button button-primary" href="{{ route('courses.create') }}">Add course</a>@endunless</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($courses->hasPages())
            <div class="pagination-wrap">{{ $courses->links() }}</div>
        @endif
    </section>
@endsection
