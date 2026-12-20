@props([
'type' => 'success'
])

<div class="mb-5 rounded-lg px-4 py-3 {{ $type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
    {{ $slot }}
</div>