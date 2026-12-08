{{-- filepath: resources/views/index.blade.php --}}
@extends('layout.master')

@section('title', 'Dashboard')

@section('content')
@php
    use App\Support\InquiryStatus;

    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = $currentUser && $currentUser->name ? explode(' ', trim($currentUser->name))[0] : null;

    $statusCounts = collect($statusCounts ?? []);
    $needAction = (int) ($statusCounts['Received'] ?? 0) + (int) ($statusCounts['Quotation Required'] ?? 0) + (int) ($statusCounts['Pending'] ?? 0);
    $won = (int) ($statusCounts['Completed'] ?? 0);
    $lost = (int) ($statusCounts['Cancelled'] ?? 0);
    $winRate = ($won + $lost) > 0 ? round($won / ($won + $lost) * 100) : null;
    $maxStatus = max(1, (int) $statusCounts->max());

    $months = collect(range(1, 12))->map(fn ($m) => (int) ($monthlyCounts[$m] ?? 0));
    $maxMonth = max(1, $months->max());
    $currentMonth = (int) now()->format('n');
    $monthDelta = ($thisMonthCount ?? 0) - ($lastMonthCount ?? 0);

    $todayFollowups = $todayFollowups ?? collect();
    $nextFollowup = $todayFollowups->first(fn ($f) => \Carbon\Carbon::parse($f->followup_date)->isFuture());
@endphp

<section class="acco-hero">
    <div class="hero-head">
        <div>
            <h1>{{ $greeting }}{{ $firstName ? ', ' . $firstName : '' }}</h1>
            <p>{{ now()->format('l j F') }} · {{ $todayFollowups->count() }} {{ Str::plural('follow-up', $todayFollowups->count()) }} today · {{ number_format($statusCounts['Quotation Required'] ?? 0) }} quotations to prepare</p>
        </div>
    </div>

    <div class="hero-kpis">
        <a href="{{ url('/inquiries') }}" class="hero-kpi">
            <small><i class="bi bi-inboxes"></i>Total inquiries</small>
            <b>{{ number_format($totalInquiries ?? 0) }}</b>
            <em><span class="up">+{{ number_format($thisMonthCount ?? 0) }}</span> this month</em>
        </a>
        <a href="{{ route('inquiries.byStatus', ['status' => 'Quotation Required']) }}" class="hero-kpi">
            <small><i class="bi bi-hourglass-split"></i>Need action</small>
            <b>{{ number_format($needAction) }}</b>
            <em>Received, quote required or pending</em>
        </a>
        <a href="{{ route('today.followups') }}" class="hero-kpi">
            <small><i class="bi bi-calendar-check"></i>Follow-ups today</small>
            <b>{{ $todayFollowups->count() }}</b>
            <em>{{ $nextFollowup ? 'Next at ' . \Carbon\Carbon::parse($nextFollowup->followup_date)->format('g:i A') : ($todayFollowups->count() ? 'All done for today' : 'Nothing scheduled') }}</em>
        </a>
        <a href="{{ route('inquiries.byStatus', ['status' => 'Quotation Sent']) }}" class="hero-kpi">
            <small><i class="bi bi-send"></i>Quotations sent</small>
            <b>{{ number_format($statusCounts['Quotation Sent'] ?? 0) }}</b>
            <em>@if($winRate !== null)<span class="up">{{ $winRate }}%</span> of closed jobs won @else Awaiting replies @endif</em>
        </a>
    </div>
</section>

<div class="dash-grid">
    <x-card title="New inquiries per month, {{ now()->year }}" :link="url('/inquiries')" link-label="All inquiries">
        <p class="card-sub">
            {{ number_format($thisMonthCount ?? 0) }} so far in {{ now()->format('F') }}
            @if(($lastMonthCount ?? 0) > 0)
                · <span class="{{ $monthDelta >= 0 ? 'delta-up' : 'delta-down' }}">{{ $monthDelta >= 0 ? '+' : '' }}{{ number_format($monthDelta) }}</span> against {{ now()->startOfMonth()->subMonth()->format('F') }}
            @endif
        </p>
        <div class="month-bars" role="img" aria-label="Inquiries received each month this year">
            @foreach($months as $i => $count)
                @php $m = $i + 1; @endphp
                <div class="mbar {{ $m === $currentMonth ? 'now' : '' }} {{ $m > $currentMonth ? 'future' : '' }}" title="{{ \Carbon\Carbon::create(null, $m, 1)->format('F') }}: {{ $count }}">
                    <b>{{ $m <= $currentMonth ? $count : '' }}</b>
                    <i style="height: {{ $m <= $currentMonth ? max(2, round($count / $maxMonth * 100)) : 2 }}%"></i>
                    <span>{{ \Carbon\Carbon::create(null, $m, 1)->format('M') }}</span>
                </div>
            @endforeach
        </div>
    </x-card>

    <x-card title="Pipeline by status" :link="route('inquiries.byStatus')" link-label="Open">
        <div class="pipe">
            @foreach(InquiryStatus::all() as $status)
                @php $count = (int) ($statusCounts[$status] ?? 0); @endphp
                <a href="{{ route('inquiries.byStatus', ['status' => $status]) }}" class="pipe-row" style="--c: {{ InquiryStatus::color($status) }}">
                    <span class="pipe-label">{{ $status }}</span>
                    <span class="pipe-track"><i style="width: {{ round($count / $maxStatus * 100) }}%"></i></span>
                    <b>{{ number_format($count) }}</b>
                </a>
            @endforeach
        </div>
    </x-card>
</div>

<div class="dash-grid rev">
    <x-card title="Today's follow-ups" :link="route('today.followups')" link-label="See all">
        @if($todayFollowups->isEmpty())
            <x-empty-state icon="bi-calendar2-check" title="Nothing scheduled today" text="Follow-ups you log for today will show here." />
        @else
            <ul class="fu-list">
                @foreach($todayFollowups->take(5) as $f)
                    @php $c = InquiryStatus::contact($f->type_of_contact); @endphp
                    <li>
                        <a href="{{ $f->inquiry ? route('inquiry.view', $f->inquiry->id) : route('today.followups') }}" class="fu-item" @if($f->inquiry) target="_blank" rel="noopener" @endif>
                            <span class="fu-time">{{ \Carbon\Carbon::parse($f->followup_date)->format('g:i') }}<small>{{ \Carbon\Carbon::parse($f->followup_date)->format('A') }}</small></span>
                            <span class="fu-ic" style="--c: {{ $c['color'] }}"><i class="bi {{ $c['icon'] }}"></i></span>
                            <span class="fu-text">
                                <b>{{ $f->inquiry->name ?? 'Deleted inquiry' }}</b>
                                <span>{{ Str::limit($f->remarks ?: $c['label'], 90) }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>

    <x-card title="Latest inquiries" :link="url('/inquiries')" link-label="View all">
        @if(($latestInquiries ?? collect())->isEmpty())
            <x-empty-state title="No inquiries yet" text="New inquiries will show here as they come in." />
        @else
            <ul class="latest">
                @foreach($latestInquiries->take(6) as $inq)
                    <li>
                        <a href="{{ route('inquiry.view', $inq->id) }}" class="latest-row" target="_blank" rel="noopener">
                            <span class="acco-avatar sm">{{ InquiryStatus::initials($inq->name) }}</span>
                            <span class="latest-main">
                                <b>{{ $inq->name }}</b>
                                <span>#{{ $inq->id }} · {{ $inq->projectType->title ?? 'No category' }}{{ $inq->location ? ' · ' . $inq->location : '' }}</span>
                            </span>
                            <x-status-pill :status="$inq->status" />
                            <span class="latest-date">{{ \Carbon\Carbon::parse($inq->date)->format('d M') }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
</div>

<x-card title="Inquiries by category">
    <div class="acco-chips cat-chips">
        @foreach($categoryCounts ?? [] as $cat)
            <a href="{{ url('/inquiry-by-type', $cat['id']) }}" class="acco-chip">{{ $cat['title'] }} <small>{{ number_format($cat['count']) }}</small></a>
        @endforeach
    </div>
</x-card>
@endsection
