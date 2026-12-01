@extends('layouts.app')

@section('title', $student->name)
@section('eyebrow', 'STUDENT DIRECTORY / PROFILE')
@section('heading', $student->name)
@section('subheading')
    Student record · #{{ str_pad((string) $student->id, 4, '0', STR_PAD_LEFT) }}
@endsection

@section('content')
    <section class="content-card detail-card">
        <div class="detail-toolbar">
            <a class="text-link" href="{{ route('students.index') }}"><span aria-hidden="true">&larr;</span> All students</a>
            <div class="form-actions">
                <a class="button button-outline" href="{{ route('students.edit', $student) }}">Edit profile</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Remove this student?')">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete</button>
                </form>
            </div>
        </div>

        <div class="profile-heading">
            <span class="avatar avatar-large avatar-teal">{{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}</span>
            <div><p class="eyebrow">STUDENT PROFILE</p><h2>{{ $student->name }}</h2><p>{{ $student->email }}</p></div>
        </div>

        <dl class="detail-grid">
            <div class="detail-item"><dt>Phone number</dt><dd>{{ $student->phone }}</dd></div>
            <div class="detail-item"><dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('F j, Y') ?? 'Not provided' }}</dd></div>
            <div class="detail-item"><dt>Age</dt><dd>{{ $student->age ?? 'Not available' }}</dd></div>
            <div class="detail-item detail-item-wide"><dt>Address</dt><dd>{{ $student->address ?: 'Not provided' }}</dd></div>
            <div class="detail-item"><dt>Record created</dt><dd>{{ $student->created_at->format('F j, Y') }}</dd></div>
            <div class="detail-item"><dt>Last updated</dt><dd>{{ $student->updated_at->format('F j, Y') }}</dd></div>
        </dl>
    </section>
@endsection
