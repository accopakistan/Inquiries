@props(['user' => null, 'counts' => [], 'projectTypes' => collect(), 'statuses' => []])
@php
    $is = fn (...$patterns) => request()->is(...$patterns);
    $inquiriesOpen = $is('inquiries', 'inquiry-by-type/*');
    $inquiriesActive = $inquiriesOpen || $is('inquiry-view/*', 'add-inquiry', 'update-inquiry-data/*', 'inquiries/*/followups*', 'inquiries/*/quotation');
    $statusOpen = $is('inquiries-by-status*');
    $exportOpen = $is('inquiries/export*');
    $name = $user->name ?? 'ACCO staff';
    $initials = collect(preg_split('/\s+/', trim($name)))->filter()->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
@endphp
<aside class="acco-side" aria-label="Main menu">
    <a href="{{ url('/') }}" class="acco-brand">
        <span class="acco-mark" aria-hidden="true">A</span>
        <span><b>ACCO</b><small>Inquiries portal</small></span>
    </a>

    <ul class="acco-nav">
        <li class="acco-nav-group">Workspace</li>
        <li>
            <a href="{{ url('/') }}" class="acco-nav-link {{ $is('/') ? 'active' : '' }}" @if($is('/')) aria-current="page" @endif title="Dashboard">
                <i class="bi bi-grid-1x2"></i><span class="lbl">Dashboard</span>
            </a>
        </li>
        <li>
            <div class="acco-nav-row">
                <a href="{{ url('/inquiries') }}" class="acco-nav-link {{ $inquiriesActive ? 'active' : '' }}" @if($is('inquiries')) aria-current="page" @endif title="Inquiries">
                    <i class="bi bi-inboxes"></i><span class="lbl">Inquiries</span>
                    @isset($counts['inquiries'])<span class="acco-count">{{ number_format($counts['inquiries']) }}</span>@endisset
                </a>
                @if(count($projectTypes))
                    <button type="button" class="acco-nav-toggle {{ $inquiriesOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#acco-nav-types" aria-expanded="{{ $inquiriesOpen ? 'true' : 'false' }}" aria-controls="acco-nav-types" aria-label="Show categories">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                @endif
            </div>
            @if(count($projectTypes))
                <ul class="acco-subnav collapse {{ $inquiriesOpen ? 'show' : '' }}" id="acco-nav-types">
                    @foreach($projectTypes as $type)
                        <li><a href="{{ url('/inquiry-by-type', $type->id) }}" class="{{ $is('inquiry-by-type/' . $type->id) ? 'active' : '' }}">{{ $type->title }}</a></li>
                    @endforeach
                </ul>
            @endif
        </li>
        <li>
            <div class="acco-nav-row">
                <a href="{{ route('inquiries.byStatus') }}" class="acco-nav-link {{ $statusOpen ? 'active' : '' }}" title="By status">
                    <i class="bi bi-kanban"></i><span class="lbl">By status</span>
                </a>
                <button type="button" class="acco-nav-toggle {{ $statusOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#acco-nav-status" aria-expanded="{{ $statusOpen ? 'true' : 'false' }}" aria-controls="acco-nav-status" aria-label="Show statuses">
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <ul class="acco-subnav collapse {{ $statusOpen ? 'show' : '' }}" id="acco-nav-status">
                @foreach($statuses as $status)
                    <li><a href="{{ route('inquiries.byStatus', ['status' => $status]) }}" class="{{ $statusOpen && request('status') === $status ? 'active' : '' }}">{{ $status }}</a></li>
                @endforeach
            </ul>
        </li>
        <li>
            <a href="{{ route('today.followups') }}" class="acco-nav-link {{ $is('today-followups') ? 'active' : '' }}" title="Follow-ups today">
                <i class="bi bi-calendar-check"></i><span class="lbl">Follow-ups today</span>
                @if(($counts['today'] ?? 0) > 0)<span class="acco-count hot">{{ $counts['today'] }}</span>@endif
            </a>
        </li>
        <li>
            <a href="{{ route('most-important') }}" class="acco-nav-link {{ $is('most-important') ? 'active' : '' }}" title="Most important">
                <i class="bi bi-star"></i><span class="lbl">Most important</span>
            </a>
        </li>

        <li class="acco-nav-group">Quotations</li>
        <li>
            <a href="{{ route('house-construction-cost-calculator') }}" class="acco-nav-link" title="House calculator">
                <i class="bi bi-house"></i><span class="lbl">House calculator</span>
            </a>
        </li>
        <li>
            <a href="{{ route('commercial-plaza-cost-calculator') }}" class="acco-nav-link" title="Plaza calculator">
                <i class="bi bi-buildings"></i><span class="lbl">Plaza calculator</span>
            </a>
        </li>
        <li>
            <a href="{{ route('hospital-design-quotation') }}" class="acco-nav-link" title="Healthcare design">
                <i class="bi bi-hospital"></i><span class="lbl">Healthcare design</span>
            </a>
        </li>

        <li class="acco-nav-group">Manage</li>
        <li>
            <a href="{{ url('/project-type') }}" class="acco-nav-link {{ $is('project-type', 'add-project-type', 'update-project-type/*') ? 'active' : '' }}" title="Categories">
                <i class="bi bi-tags"></i><span class="lbl">Categories</span>
            </a>
        </li>
        <li>
            <div class="acco-nav-row">
                <a href="{{ route('inquiries.exportDateForm') }}" class="acco-nav-link {{ $exportOpen ? 'active' : '' }}" title="Export">
                    <i class="bi bi-box-arrow-up"></i><span class="lbl">Export</span>
                </a>
                <button type="button" class="acco-nav-toggle {{ $exportOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#acco-nav-export" aria-expanded="{{ $exportOpen ? 'true' : 'false' }}" aria-controls="acco-nav-export" aria-label="Show export options">
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <ul class="acco-subnav collapse {{ $exportOpen ? 'show' : '' }}" id="acco-nav-export">
                <li><a href="{{ route('inquiries.export') }}">All inquiries (CSV)</a></li>
                <li><a href="{{ route('inquiries.exportDateForm') }}" class="{{ $is('inquiries/export-date') ? 'active' : '' }}">Phone numbers by date</a></li>
                <li><a href="{{ route('inquiries.exportProjectTypeForm') }}" class="{{ $is('inquiries/export-project-type') ? 'active' : '' }}">By category (CSV)</a></li>
                <li><a href="{{ route('inquiries.exportStatusForm') }}" class="{{ $is('inquiries/export-status') ? 'active' : '' }}">By status (Excel)</a></li>
            </ul>
        </li>
    </ul>

    <div class="acco-me">
        <span class="acco-avatar" aria-hidden="true">{{ $initials ?: 'A' }}</span>
        <span class="who"><b>{{ $name }}</b>@if($user && $user->email)<span>{{ $user->email }}</span>@endif</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="acco-icon-btn plain" title="Sign out" aria-label="Sign out"><i class="bi bi-box-arrow-right"></i></button>
        </form>
    </div>
</aside>
