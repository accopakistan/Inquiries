@props(['counts' => []])
@php $is = fn (...$p) => request()->is(...$p); @endphp
<nav class="acco-tabbar" aria-label="Main">
    <a href="{{ url('/') }}" class="acco-tab {{ $is('/') ? 'active' : '' }}" @if($is('/')) aria-current="page" @endif>
        <i class="bi {{ $is('/') ? 'bi-house-door-fill' : 'bi-house-door' }}"></i><span>Home</span>
    </a>
    @php $inq = $is('inquiries', 'inquiry-by-type/*', 'inquiries-by-status*', 'inquiry-view/*', 'update-inquiry-data/*', 'most-important'); @endphp
    <a href="{{ url('/inquiries') }}" class="acco-tab {{ $inq ? 'active' : '' }}" @if($is('inquiries')) aria-current="page" @endif>
        <i class="bi {{ $inq ? 'bi-inboxes-fill' : 'bi-inboxes' }}"></i><span>Inquiries</span>
    </a>
    <a href="{{ url('/add-inquiry') }}" class="acco-tab acco-tab-new {{ $is('add-inquiry') ? 'active' : '' }}">
        <i class="bi bi-plus-lg"></i><span>New inquiry</span>
    </a>
    <a href="{{ route('today.followups') }}" class="acco-tab {{ $is('today-followups') ? 'active' : '' }}">
        <i class="bi {{ $is('today-followups') ? 'bi-calendar-check-fill' : 'bi-calendar-check' }}"></i><span>Today</span>
        @if(($counts['today'] ?? 0) > 0)<span class="badge-dot">{{ $counts['today'] > 99 ? '99+' : $counts['today'] }}</span>@endif
    </a>
    <button type="button" class="acco-tab" data-sheet-open="acco-more-sheet" aria-haspopup="dialog">
        <i class="bi bi-grid"></i><span>More</span>
    </button>
</nav>
