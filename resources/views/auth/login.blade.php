@extends('layouts.app')

@section('title', 'Log in')
@section('eyebrow', 'WELCOME BACK')
@section('heading', 'Log in to your account')
@section('subheading', 'Access your courses and shared student records.')

@section('content')
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="email">Email <span class="text-red-600">*</span></label>
                    <input id="email" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="password">Password <span class="text-red-600">*</span></label>
                    <input id="password" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="password" name="password" autocomplete="current-password" required>
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="flex items-center gap-2 text-sm text-gray-700" for="remember">
                        <input id="remember" class="h-4 w-4 rounded border-gray-300 text-blue-600" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        Remember me
                    </label>
                </div>
            </div>
            <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">New to the institute? <a class="font-medium text-blue-600 hover:text-blue-800" href="{{ route('register') }}">Create an account</a></p>
                <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Log in</button>
            </div>
        </form>
    </section>
@endsection
