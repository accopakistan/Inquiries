{{-- filepath: resources/views/partials/inquiries-results.blade.php
     Returned on its own for live search (AJAX) and included by inquiries.blade.php. --}}
@if(request('search'))
    <p class="results-for">
        {{ number_format($data->total()) }} {{ Str::plural('result', $data->total()) }} for <b>“{{ request('search') }}”</b>
    </p>
@endif

@include('partials.inquiry-list', [
    'data' => $data,
    'emptyTitle' => request('search') ? 'No matches' : 'No inquiries here yet',
    'emptyText' => request('search') ? 'Nothing matches that name, phone, email, location or ID.' : 'Inquiries you add will show here.',
])
