@extends('layouts.app')

@section('title', 'Edit course')
@section('eyebrow', 'COURSE CATALOGUE')
@section('heading', 'Edit course')
@section('subheading')
    Update the details for {{ $course->name }}.
@endsection

@section('content')
    <section class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:max-w-3xl sm:p-6">
        @include('partials.form-errors')
        @include('courses._form')
    </section>
@endsection
