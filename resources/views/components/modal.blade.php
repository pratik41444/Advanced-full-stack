@props(['id'])

<div id="{{ $id }}" class="modal" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="{{ $id }}-title">Confirm</h2>
            <button type="button" class="modal-close" aria-label="Close" data-modal-close>&times;</button>
        </div>
        <div class="modal-body">
            {{ $slot }}
        </div>
    </div>
</div>
