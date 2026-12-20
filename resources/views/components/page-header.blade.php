@props([
'title',
'description' => null
])

<div class="mb-7 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="mb-1 text-2xl font-bold text-slate-900">{{ $title }}</h1>

        @if($description)
        <p class="text-sm text-slate-500">{{ $description }}</p>
        @endif
    </div>

    <div>
        {{$slot}}
    </div>
</div>