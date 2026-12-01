@extends('layouts.app')

@section('title', 'Edit student')
@section('eyebrow', 'STUDENT DIRECTORY')
@section('heading', 'Edit student')
@section('subheading')
    Update the details for {{ $student->name }}.
@endsection

@section('content')
    <section class="form-card">
        @include('partials.form-errors')
        @include('students._form')
    </section>
@endsection
