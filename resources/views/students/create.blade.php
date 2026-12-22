@extends('layouts.app')

@section('title', 'Add student')
@section('eyebrow', 'STUDENT DIRECTORY')
@section('heading', 'Add a student')
@section('subheading', 'Enter the student details below. Fields marked required must be completed.')

@section('content')
    <section class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:max-w-3xl sm:p-6">
        @include('partials.form-errors')
        @include('students._form')
    </section>
@endsection
