<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')

    <p class="mb-4 text-sm text-slate-600">Are you sure you want to delete this task?</p>

    <div class="mb-1 text-sm text-slate-500">Task</div>
    <div class="mb-4 font-semibold text-slate-900">{{ $task->title }}</div>

    <p class="mb-5 text-sm text-red-600">This action cannot be undone.</p>

    <div class="flex flex-wrap gap-2">
        <button id="delete-button" data-id="{{ $task->id }}" type="button" class="inline-flex items-center justify-center rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700" onclick="confirmDelete(this)">
            Yes, Delete
        </button>

        <button type="button" class="inline-flex items-center justify-center rounded-md bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300" data-modal-close>
            Cancel
        </button>
    </div>
</form>
