@extends('layouts.app')

@section('title', 'Add course')
@section('eyebrow', 'COURSE CATALOGUE')
@section('heading', 'Create a course')
@section('subheading', 'Add a program to your institute catalogue.')

@section('content')
    <section class="form-card">
        @include('partials.form-errors')
        @include('courses._form')
    </section>
@endsection
