@props(['id' => 'search', 'placeholder' => 'Search...'])

<input
    id="{{ $id }}"
    type="search"
    class="form-control searchbar"
    placeholder="{{ $placeholder }}"
    aria-label="{{ $placeholder }}"
>
