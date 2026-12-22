@extends('layouts.app')

@section('title', 'Add course')
@section('eyebrow', 'COURSE CATALOGUE')
@section('heading', 'Create a course')
@section('subheading', 'Add a program to your institute catalogue.')

@section('content')
    <section class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:max-w-3xl sm:p-6">
        @include('partials.form-errors')
        @include('courses._form')
    </section>
@endsection
