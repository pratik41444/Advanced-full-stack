<aside class="w-full bg-gray-900 px-4 py-4 text-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:px-5 md:py-6" aria-label="Main navigation">
    <a class="flex items-center gap-3 rounded-lg px-2 py-2" href="{{ route('dashboard') }}">
        <span class="grid h-10 w-10 place-items-center rounded-lg bg-blue-600 text-xl font-bold" aria-hidden="true">C</span>
        <span class="font-bold">Training Institute<small class="block text-xs font-normal text-gray-400">Institute workspace</small></span>
    </a>
    <div class="mt-3 flex flex-col gap-1 md:mt-6">
        <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-widest text-gray-500">Workspace</p>
        <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : '' }}" href="{{ route('dashboard') }}">
            <span class="text-xs text-gray-500" aria-hidden="true">01</span> Overview
        </a>
        @auth
            <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : '' }}" href="{{ route('students.index') }}">
                <span class="text-xs text-gray-500" aria-hidden="true">02</span> Students
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : '' }}" href="{{ route('courses.index') }}">
                <span class="text-xs text-gray-500" aria-hidden="true">03</span> Courses
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="flex w-full cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm text-gray-300 hover:bg-gray-800 hover:text-white" type="submit">
                    <span class="text-xs text-gray-500" aria-hidden="true">↪</span> Log Out
                </button>
            </form>
        @endauth
        @guest
            <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : '' }}" href="{{ route('register') }}">
                <span class="text-xs text-gray-500" aria-hidden="true">02</span> Register
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : '' }}" href="{{ route('login') }}">
                <span class="text-xs text-gray-500" aria-hidden="true">03</span> Login
            </a>
        @endguest
    </div>
    <div class="mt-4 hidden items-start gap-3 rounded-lg border border-gray-700 px-3 py-3 text-xs text-gray-300 md:flex">
        <span class="mt-1 h-2 w-2 rounded-full bg-green-400" aria-hidden="true"></span>
        <div><strong class="block">Workshop 6</strong><small class="text-gray-500">Shared institute workspace</small></div>
    </div>
</aside>
