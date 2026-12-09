@extends('layouts.app')

@section('title', 'Log in')
@section('eyebrow', 'WELCOME BACK')
@section('heading', 'Log in to your account')
@section('subheading', 'Access your courses and shared student records.')

@section('content')
    <section class="content-card auth-card">
        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field field-full">
                    <label for="email">Email <span class="required-mark">*</span></label>
                    <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field field-full">
                    <label for="password">Password <span class="required-mark">*</span></label>
                    <input id="password" class="input" type="password" name="password" autocomplete="current-password" required>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field field-full">
                    <label class="remember-row" for="remember">
                        <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        Remember me
                    </label>
                </div>
            </div>
            <div class="form-footer">
                <p>New to the institute? <a class="text-link" href="{{ route('register') }}">Create an account</a></p>
                <button class="button button-primary" type="submit">Log in</button>
            </div>
        </form>
    </section>
@endsection
