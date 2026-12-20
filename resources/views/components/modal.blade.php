@props(['id'])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
        <div class="mb-5 flex items-center justify-between">
            <h2 id="{{ $id }}-title" class="text-lg font-bold text-slate-900">Confirm</h2>
            <button type="button" class="text-2xl leading-none text-slate-500 hover:text-slate-800" aria-label="Close" data-modal-close>&times;</button>
        </div>
        <div class="modal-body">
            {{ $slot }}
        </div>
    </div>
</div>
