@extends('layouts.app')

@section('title', 'Edit course')
@section('eyebrow', 'COURSE CATALOGUE')
@section('heading', 'Edit course')
@section('subheading')
    Update the details for {{ $course->name }}.
@endsection

@section('content')
    <section class="form-card">
        @include('partials.form-errors')
        @include('courses._form')
    </section>
@endsection
