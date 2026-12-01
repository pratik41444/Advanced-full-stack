@extends('layouts.app')

@section('title', $course->name)
@section('eyebrow', 'COURSE CATALOGUE / PROGRAM')
@section('heading', $course->name)
@section('subheading')
    Course record · {{ $course->duration }} weeks
@endsection

@section('content')
    <section class="content-card detail-card">
        <div class="detail-toolbar">
            <a class="text-link" href="{{ route('courses.index') }}"><span aria-hidden="true">&larr;</span> All courses</a>
            <div class="form-actions">
                <a class="button button-outline" href="{{ route('courses.edit', $course) }}">Edit course</a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Remove this course?')">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete</button>
                </form>
            </div>
        </div>

        <div class="profile-heading">
            <span class="avatar avatar-large avatar-violet">{{ mb_strtoupper(mb_substr($course->name, 0, 1)) }}</span>
            <div><p class="eyebrow">COURSE OVERVIEW</p><h2>{{ $course->name }}</h2><p>{{ $course->duration }} weeks · <span class="tag tag-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span></p></div>
        </div>

        <div class="description-panel"><p class="eyebrow">ABOUT THIS COURSE</p><p>{{ $course->description }}</p></div>
        <dl class="detail-grid">
            <div class="detail-item"><dt>Course fee</dt><dd class="fee-cell">Rs. {{ number_format((float) $course->fee, 2) }}</dd></div>
            <div class="detail-item"><dt>Availability</dt><dd><span class="status-pill {{ $course->is_active ? 'status-active' : 'status-inactive' }}"><span aria-hidden="true"></span>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></dd></div>
            <div class="detail-item"><dt>Record created</dt><dd>{{ $course->created_at->format('F j, Y') }}</dd></div>
            <div class="detail-item"><dt>Last updated</dt><dd>{{ $course->updated_at->format('F j, Y') }}</dd></div>
        </dl>
    </section>
@endsection
