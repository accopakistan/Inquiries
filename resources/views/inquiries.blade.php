{{-- filepath: resources/views/inquiries.blade.php --}}
@extends('layout.master')

@section('title', 'Inquiries')

@section('content')
@php
    use App\Support\InquiryStatus;
    $statusCounts = collect($statusCounts ?? []);
    $allCount = (int) $statusCounts->sum();
    $chipUrl = fn ($s) => url('/inquiries') . '?' . http_build_query(array_filter(['status' => $s, 'type' => $typeId ?? null, 'search' => request('search')]));
    $currentType = ($projectTypes ?? collect())->firstWhere('id', $typeId ?? null);
@endphp

<x-page-header title="Inquiries" :subtitle="number_format($data->total()) . ' ' . Str::plural('inquiry', $data->total()) . ($status ? ' · ' . $status : '') . ($currentType ? ' · ' . $currentType->title : '') . ' · newest first'">
    <x-slot name="actions">
        <div class="dropdown">
            <button class="acco-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-box-arrow-up"></i>Export<i class="bi bi-chevron-down small"></i></button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('inquiries.export') }}"><i class="bi bi-filetype-csv me-2"></i>All inquiries (CSV)</a></li>
                <li><a class="dropdown-item" href="{{ route('inquiries.exportDateForm') }}"><i class="bi bi-calendar-range me-2"></i>Phone numbers by date</a></li>
                <li><a class="dropdown-item" href="{{ route('inquiries.exportProjectTypeForm') }}"><i class="bi bi-funnel me-2"></i>By category (CSV)</a></li>
                <li><a class="dropdown-item" href="{{ route('inquiries.exportStatusForm') }}"><i class="bi bi-file-earmark-excel me-2"></i>By status (Excel)</a></li>
            </ul>
        </div>
        <a href="{{ url('/add-inquiry') }}" class="acco-btn acco-btn-primary"><i class="bi bi-plus-lg"></i>New inquiry</a>
    </x-slot>
</x-page-header>

@if(session('success'))
    <div class="acco-flash" role="status"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
@endif

<div class="list-toolbar">
    <form id="inquiry-search-form" method="GET" action="{{ url('/inquiries') }}" class="list-search" role="search">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input type="search" id="inquiry-search-input" name="search" class="acco-input" placeholder="Search name, phone, email, location or ID" value="{{ request('search') }}" autocomplete="off" aria-label="Search inquiries">
        <span class="search-spinner" id="inquiry-search-spinner" aria-hidden="true"></span>
        <button type="button" id="inquiry-search-clear" class="list-search-clear {{ request('search') ? '' : 'd-none' }}" aria-label="Clear search"><i class="bi bi-x-circle-fill"></i></button>
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        @if($typeId)<input type="hidden" name="type" value="{{ $typeId }}">@endif
    </form>

    <form method="GET" action="{{ url('/inquiries') }}" class="list-type">
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <label for="type-filter" class="visually-hidden">Category</label>
        <select id="type-filter" name="type" class="acco-input" onchange="this.form.submit()">
            <option value="">All categories</option>
            @foreach($projectTypes as $pt)
                <option value="{{ $pt->id }}" @selected($typeId == $pt->id)>{{ $pt->title }}</option>
            @endforeach
        </select>
    </form>
</div>

<nav class="acco-chips chip-scroll" aria-label="Filter by status">
    <a href="{{ $chipUrl(null) }}" class="acco-chip {{ $status ? '' : 'active' }}" @if(!$status) aria-current="true" @endif>All <small>{{ number_format($allCount) }}</small></a>
    @foreach(InquiryStatus::all() as $s)
        <a href="{{ $chipUrl($s) }}" class="acco-chip {{ $status === $s ? 'active' : '' }}" @if($status === $s) aria-current="true" @endif>
            <span class="chip-dot" style="background: {{ InquiryStatus::color($s) }}"></span>{{ $s }} <small>{{ number_format($statusCounts[$s] ?? 0) }}</small>
        </a>
    @endforeach
</nav>

<div id="inquiries-results" aria-live="polite">
    @include('partials.inquiries-results')
</div>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('inquiry-search-form');
    const input = document.getElementById('inquiry-search-input');
    const spinner = document.getElementById('inquiry-search-spinner');
    const clearBtn = document.getElementById('inquiry-search-clear');
    const results = document.getElementById('inquiries-results');
    const baseUrl = form.getAttribute('action');
    let debounceTimer = null;
    let activeRequest = null;

    function buildUrl(term) {
        const params = new URLSearchParams(new FormData(form));
        if (term) params.set('search', term); else params.delete('search');
        const qs = params.toString();
        return qs ? `${baseUrl}?${qs}` : baseUrl;
    }

    function fetchResults(url) {
        spinner.classList.add('active');
        results.classList.add('is-loading');
        if (activeRequest) activeRequest.abort();
        const controller = new AbortController();
        activeRequest = controller;

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then((response) => response.text())
            .then((html) => {
                results.innerHTML = html;
                window.history.replaceState({}, '', url);
            })
            .catch((err) => { if (err.name !== 'AbortError') window.ACCO && ACCO.toast('Search failed. Check your connection.', 'error'); })
            .finally(() => {
                spinner.classList.remove('active');
                results.classList.remove('is-loading');
                activeRequest = null;
            });
    }

    input.addEventListener('input', function () {
        const term = input.value.trim();
        clearBtn.classList.toggle('d-none', term === '');
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchResults(buildUrl(term)), 350);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchResults(buildUrl(input.value.trim()));
    });

    clearBtn.addEventListener('click', function () {
        input.value = '';
        clearBtn.classList.add('d-none');
        clearTimeout(debounceTimer);
        fetchResults(buildUrl(''));
        input.focus();
    });

    // Page through live results without a full reload.
    const inquiriesPath = new URL(baseUrl, window.location.href).pathname;
    results.addEventListener('click', function (e) {
        const link = e.target.closest('.list-pager a');
        if (!link || link.origin !== window.location.origin || link.pathname !== inquiriesPath) return;
        e.preventDefault();
        fetchResults(link.href);
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
})();
</script>
@endpush
