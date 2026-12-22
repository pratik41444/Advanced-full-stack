@extends('layouts.app')

@section('title', 'Register')
@section('eyebrow', 'JOIN THE INSTITUTE')
@section('heading', 'Create an account')
@section('subheading', 'Register to manage courses and shared student records.')

@section('content')
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Name <span class="text-red-600">*</span></label>
                    <input id="name" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="email">Email <span class="text-red-600">*</span></label>
                    <input id="email" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="password">Password <span class="text-red-600">*</span></label>
                    <input id="password" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="password" name="password" autocomplete="new-password" required>
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700" for="password_confirmation">Confirm password <span class="text-red-600">*</span></label>
                    <input id="password_confirmation" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>
            </div>
            <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">Already registered? <a class="font-medium text-blue-600 hover:text-blue-800" href="{{ route('login') }}">Log in</a></p>
                <button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Create account</button>
            </div>
        </form>
    </section>
@endsection
