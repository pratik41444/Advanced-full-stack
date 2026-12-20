@props(['id' => 'search', 'placeholder' => 'Search...'])

<input
    id="{{ $id }}"
    type="search"
    class="mb-5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
    placeholder="{{ $placeholder }}"
    aria-label="{{ $placeholder }}"
>
