@extends('layouts.app')

@section('title', 'Add student')
@section('eyebrow', 'STUDENT DIRECTORY')
@section('heading', 'Add a student')
@section('subheading', 'Enter the student details below. Fields marked required must be completed.')

@section('content')
    <section class="form-card">
        @include('partials.form-errors')
        @include('students._form')
    </section>
@endsection
