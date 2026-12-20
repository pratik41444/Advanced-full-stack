<x-layouts.app title="Log in">
    <x-page-header title="Log in" description="Sign in to see your tasks" />
    <div class="mb-5 max-w-lg rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />
            <label class="mb-5 flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>
            <x-button type="submit">Log in</x-button>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-md bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300">Create an account</a>
        </form>
    </div>
</x-layouts.app>
