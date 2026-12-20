@props(['task'])

<article class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <h2 class="mb-2 text-lg font-bold text-slate-900">{{ $task->title }}</h2>

    <p class="mb-4 line-clamp-3 min-h-12 text-sm leading-relaxed text-slate-600">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    @php
        $statusClasses = match ($task->status) {
            'in_progress' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            default => 'bg-amber-100 text-amber-800',
        };
    @endphp

    <div class="mb-5 mt-auto flex items-center justify-between gap-3">
        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
        <span class="text-xs text-slate-500">
            Due: {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </span>
    </div>

    <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        <a href="{{ route('tasks.show', $task) }}"
            class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            View
        </a>

        @can('manage-task', $task)
        <a href="{{ route('tasks.edit', $task) }}"
            class="inline-flex items-center justify-center rounded-md bg-slate-200 px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300">
            Edit
        </a>

        <button type="button"
            class="ml-auto inline-flex items-center justify-center rounded-md bg-red-100 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-200"
            data-id="{{ $task->id }}"
            onclick="openDeleteModal(this)">
            Delete
        </button>
        @endcan
    </div>
</article>
