@props(['id', 'title' => null])
{{-- A bottom sheet on phones and a centred dialog from 768px.
     Open it with any element that has data-sheet-open="{{ id }}". --}}
<div class="acco-sheet" id="{{ $id }}" role="dialog" aria-modal="true" @if($title) aria-labelledby="{{ $id }}-title" @endif hidden>
    <div class="acco-sheet-backdrop" data-sheet-close></div>
    <div class="acco-sheet-panel" tabindex="-1">
        <div class="acco-sheet-grab" data-sheet-grab aria-hidden="true"></div>
        @if($title)
            <div class="acco-sheet-head">
                <h2 id="{{ $id }}-title">{{ $title }}</h2>
                <button type="button" class="acco-icon-btn plain" data-sheet-close aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
        @endif
        {{ $slot }}
    </div>
</div>
