@props([
'type' => 'button',
'variant' => 'primary'
])

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => match ($variant) {
        'primary' => 'inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700',
        'secondary' => 'inline-flex items-center justify-center rounded-md bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300',
        'danger' => 'inline-flex items-center justify-center rounded-md bg-red-100 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-200',
        'outline' => 'inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50',
        default => 'inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700',
    }]) }}>

    {{ $slot }}

</button>