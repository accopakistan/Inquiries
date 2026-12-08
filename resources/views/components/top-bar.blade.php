@props(['back' => null])
@php
    // Section name for the breadcrumb and the phone title bar.
    $sections = [
        ['/', 'Dashboard', null],
        ['inquiries/export*', 'Export', 'Inquiries'],
        ['inquiries/*/followups*', 'Follow-ups', 'Inquiries'],
        ['inquiries/*/quotation', 'Prepare quotation', 'Inquiries'],
        ['inquiries', 'Inquiries', 'Workspace'],
        ['inquiry-by-type/*', 'Inquiries', 'Workspace'],
        ['inquiries-by-status*', 'By status', 'Inquiries'],
        ['inquiry-view/*', 'Inquiry', 'Inquiries'],
        ['add-inquiry', 'New inquiry', 'Inquiries'],
        ['update-inquiry-data/*', 'Edit inquiry', 'Inquiries'],
        ['today-followups', 'Follow-ups today', 'Workspace'],
        ['most-important', 'Most important', 'Workspace'],
        ['project-type', 'Categories', 'Manage'],
        ['add-project-type', 'New category', 'Categories'],
        ['update-project-type/*', 'Edit category', 'Categories'],
    ];
    $title = 'ACCO';
    $trail = null;
    foreach ($sections as [$pattern, $label, $parent]) {
        if (request()->is($pattern)) { $title = $label; $trail = $parent; break; }
    }
@endphp
<header class="acco-top" id="acco-top">
    @if($back)
        <a href="{{ $back }}" class="acco-back" style="display:none"><i class="bi bi-chevron-left"></i>Back</a>
    @endif
    <a href="{{ url('/') }}" class="acco-mark acco-top-mark" aria-label="Dashboard">A</a>
    <div class="acco-crumb">
        @if($trail)<span class="trail">{{ $trail }} / </span>@endif<b>{{ $title }}</b>
    </div>

    <form class="acco-search" role="search" method="GET" action="{{ url('/inquiries') }}">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input type="search" name="search" id="acco-search-input" value="{{ request()->is('inquiries') ? request('search') : '' }}" placeholder="Search name, phone, ID" aria-label="Search inquiries" autocomplete="off">
        <span class="acco-kbd" aria-hidden="true">Ctrl K</span>
    </form>

    <button type="button" class="acco-icon-btn acco-mobile-only" data-sheet-open="acco-search-sheet" aria-label="Search">
        <i class="bi bi-search"></i>
    </button>
    <button type="button" class="acco-icon-btn" id="theme-toggle-btn" data-theme-toggle aria-label="Switch to dark mode" title="Switch theme">
        <i class="bi bi-moon-stars"></i>
    </button>
    <a href="{{ url('/add-inquiry') }}" class="acco-btn acco-btn-primary acco-desktop-only"><i class="bi bi-plus-lg"></i>New inquiry</a>
</header>
