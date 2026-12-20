<aside class="w-full bg-slate-900 px-5 py-6 text-white md:w-60 md:min-h-screen md:flex-none">
    <div class="mb-8 text-xl font-bold tracking-wide">
        Task Manager
    </div>
    <nav>
        @auth
        <a href="{{ route('tasks.index') }}"
            class="mb-2 block rounded-md px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white {{ request()->routeIs('tasks.index') ? 'bg-slate-700 text-white' : '' }}">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
            class="mb-2 block rounded-md px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white {{ request()->routeIs('tasks.create') ? 'bg-slate-700 text-white' : '' }}">
            Create Task
        </a>
        <div class="mt-6 border-t border-slate-700 pt-5">
            <div class="mb-3 px-4 text-sm text-slate-300">{{ auth()->user()->name }}</div>
        <form action="{{ route('logout') }}" method="POST" class="px-4">
            @csrf
            <x-button type="submit" variant="outline" class="w-full border-slate-600 bg-slate-900 text-white hover:bg-slate-800">Log out</x-button>
        </form>
        </div>
        @endauth

        @guest
        <a href="{{ route('login') }}" class="mb-2 block rounded-md px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white {{ request()->routeIs('login') ? 'bg-slate-700 text-white' : '' }}">Log in</a>
        <a href="{{ route('register') }}" class="block rounded-md px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white {{ request()->routeIs('register') ? 'bg-slate-700 text-white' : '' }}">Register</a>
        @endguest
    </nav>

</aside>