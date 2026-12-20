<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div class="mb-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <x-searchbar id="search" placeholder="Search tasks..." />

        <div id="task-grid" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($tasks as $task)
                <x-task-card :task="$task" />
            @empty
                <div class="col-span-full py-10 text-center text-slate-500">
                    <h3 class="mb-1 text-lg font-semibold text-slate-700">No tasks found</h3>
                    <p>Create your first task to get started.</p>
                </div>
            @endforelse
        </div>

        <div id="task-pagination" class="pagination">
            @if($tasks->lastPage() > 1)
                <nav aria-label="Pagination">
                    @for($page = 1; $page <= $tasks->lastPage(); $page++)
                        <button
                            type="button"
                            class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50"
                            data-page="{{ $page }}"
                            @disabled($page === $tasks->currentPage())
                        >
                            {{ $page }}
                        </button>
                    @endfor
                </nav>
            @endif
        </div>

    </div>

    <x-modal id="task-modal" />

    @push('scripts')
        <script src="{{ asset('js/tasks.js') }}"></script>
    @endpush

</x-layouts.app>