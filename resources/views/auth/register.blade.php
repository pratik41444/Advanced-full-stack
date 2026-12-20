<x-layouts.app title="Register">
    <x-page-header title="Create an account" description="Register to manage your own tasks" />
    <div class="mb-5 max-w-lg rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <x-form.input label="Name" name="name" />
            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />
            <x-form.input label="Confirm Password" name="password_confirmation" type="password" />
            <x-button type="submit">Register</x-button>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300">I already have an account</a>
        </form>
    </div>
</x-layouts.app>
