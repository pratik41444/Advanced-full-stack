@extends('layouts.app')

@section('title', 'Register')
@section('eyebrow', 'JOIN THE INSTITUTE')
@section('heading', 'Create an account')
@section('subheading', 'Register to manage courses and shared student records.')

@section('content')
    <section class="content-card auth-card">
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field field-full">
                    <label for="name">Name <span class="required-mark">*</span></label>
                    <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field field-full">
                    <label for="email">Email <span class="required-mark">*</span></label>
                    <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password">Password <span class="required-mark">*</span></label>
                    <input id="password" class="input" type="password" name="password" autocomplete="new-password" required>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirm password <span class="required-mark">*</span></label>
                    <input id="password_confirmation" class="input" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>
            </div>
            <div class="form-footer">
                <p>Already registered? <a class="text-link" href="{{ route('login') }}">Log in</a></p>
                <button class="button button-primary" type="submit">Create account</button>
            </div>
        </form>
    </section>
@endsection
