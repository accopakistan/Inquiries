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

<section class="acco-card trend-card" id="trend" aria-labelledby="trend-title">
    <div class="trend-head">
        <div class="trend-title">
            <h2 id="trend-title">Inquiry trends</h2>
            <p id="trend-sub">Loading…</p>
        </div>
        <div class="trend-controls">
            <div class="trend-seg" role="group" aria-label="Group by">
                <button type="button" data-range="days" aria-pressed="false">Days</button>
                <button type="button" data-range="months" aria-pressed="true">Months</button>
                <button type="button" data-range="years" aria-pressed="false">Years</button>
            </div>
            <label for="trend-source" class="visually-hidden">Source</label>
            <select id="trend-source" class="acco-input trend-source">
                <option value="*">All sources</option>
                @foreach(\App\Support\InquiryStatus::SOURCES as $src => $icon)
                    <option value="{{ $src }}">{{ $src }}</option>
                @endforeach
                <option value="">Source not recorded</option>
            </select>
        </div>
    </div>

    <div class="trend-legend" id="trend-legend" role="group" aria-label="Show or hide lines"></div>

    <div class="trend-canvas">
        <canvas id="trend-chart" role="img" aria-label="Line chart of inquiries received, quotations sent, pending, completed and cancelled over time"></canvas>
        <p class="trend-empty" id="trend-empty" hidden><i class="bi bi-graph-up"></i><span></span></p>
    </div>

    <p class="trend-note"><i class="bi bi-info-circle"></i>Each point counts the inquiries received in that day, month or year. Quotation sent, pending, completed and cancelled show where those inquiries stand today, because the system keeps only each inquiry's current status.</p>
</section>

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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    if (!window.Chart) return;
    const data = @json($trend);
    const canvas = document.getElementById('trend-chart');
    const legendEl = document.getElementById('trend-legend');
    const subEl = document.getElementById('trend-sub');
    const sourceEl = document.getElementById('trend-source');
    const segButtons = document.querySelectorAll('.trend-seg [data-range]');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // "all" is every inquiry received; the rest are by current status.
    const SERIES = [
        { key: 'all', label: 'Received', light: '#1E356B', dark: '#C9D8F5', fill: true },
        { key: 'Quotation Sent', label: 'Quotation sent', light: '#2991FB', dark: '#4AA6FF' },
        { key: 'Pending', label: 'Pending', light: '#CA8A04', dark: '#FBBF24' },
        { key: 'Completed', label: 'Completed', light: '#059669', dark: '#34D399' },
        { key: 'Cancelled', label: 'Cancelled', light: '#DC2626', dark: '#F87171' },
    ];
    const hidden = new Set();
    let range = 'months';
    let chart = null;

    const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const pad = (n) => String(n).padStart(2, '0');
    const [ty, tm, td] = data.today.split('-').map(Number);

    function periods() {
        const list = [];
        if (range === 'days') {
            for (let i = 29; i >= 0; i--) {
                const d = new Date(Date.UTC(ty, tm - 1, td - i));
                list.push({ key: `${d.getUTCFullYear()}-${pad(d.getUTCMonth() + 1)}-${pad(d.getUTCDate())}`, label: `${d.getUTCDate()} ${MONTHS[d.getUTCMonth()]}` });
            }
        } else if (range === 'months') {
            for (let i = 11; i >= 0; i--) {
                const d = new Date(Date.UTC(ty, tm - 1 - i, 1));
                const m = d.getUTCMonth();
                list.push({ key: `${d.getUTCFullYear()}-${pad(m + 1)}`, label: `${MONTHS[m]} ’${String(d.getUTCFullYear()).slice(2)}` });
            }
        } else {
            const years = data.years.map((r) => +r[0]).filter(Boolean);
            const first = years.length ? Math.min(...years) : ty;
            for (let y = first; y <= ty; y++) list.push({ key: String(y), label: String(y) });
        }
        return list;
    }

    function aggregate(list) {
        const source = sourceEl.value;
        const index = new Map(list.map((p, i) => [p.key, i]));
        const out = Object.fromEntries(SERIES.map((s) => [s.key, new Array(list.length).fill(0)]));
        data[range].forEach(([p, status, src, c]) => {
            if (source !== '*' && src !== source) return;
            const i = index.get(String(p));
            if (i === undefined) return;
            out.all[i] += c;
            if (out[status]) out[status][i] += c;
        });
        return out;
    }

    function themeColour(s) { return document.documentElement.classList.contains('dark-theme') ? s.dark : s.light; }
    function cssVar(name) { return getComputedStyle(document.documentElement).getPropertyValue(name).trim(); }
    const sum = (arr) => arr.reduce((a, b) => a + b, 0);

    function renderLegend(values) {
        legendEl.innerHTML = '';
        SERIES.forEach((s) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'trend-key';
            btn.setAttribute('aria-pressed', hidden.has(s.key) ? 'false' : 'true');
            btn.style.setProperty('--k', themeColour(s));
            const dot = document.createElement('span'); dot.className = 'k-dot';
            const name = document.createElement('span'); name.className = 'k-name'; name.textContent = s.label;
            const total = document.createElement('b'); total.textContent = sum(values[s.key]).toLocaleString('en-US');
            btn.append(dot, name, total);
            btn.addEventListener('click', () => {
                hidden.has(s.key) ? hidden.delete(s.key) : hidden.add(s.key);
                if (hidden.size === SERIES.length) hidden.delete(s.key); // keep at least one line
                draw();
            });
            legendEl.appendChild(btn);
        });
    }

    function renderSubtitle(values, list) {
        const what = range === 'days' ? 'Last 30 days' : range === 'months' ? 'Last 12 months' : `${list[0].label} to ${list[list.length - 1].label}`;
        const from = sourceEl.value === '*' ? '' : ` · from ${sourceEl.value || 'unrecorded sources'}`;
        const received = sum(values.all);
        const won = sum(values.Completed);
        const rate = received ? Math.round(won / received * 100) : 0;
        subEl.textContent = `${what}${from} · ${received.toLocaleString('en-US')} received · ${rate}% completed`;
    }

    function draw() {
        const list = periods();
        const values = aggregate(list);
        renderLegend(values);
        renderSubtitle(values, list);

        const empty = document.getElementById('trend-empty');
        empty.hidden = sum(values.all) > 0;
        if (!empty.hidden) {
            const when = range === 'days' ? 'in the last 30 days' : range === 'months' ? 'in the last 12 months' : 'yet';
            empty.querySelector('span').textContent = `No inquiries ${sourceEl.value === '*' ? '' : 'from this source '}received ${when}.`;
        }

        const ink2 = cssVar('--acco-ink-2') || '#46536E';
        const mute = cssVar('--acco-mute') || '#7A869F';
        const line = cssVar('--acco-line') || '#E6EBF3';
        const surface = cssVar('--acco-surface') || '#fff';
        const ctx = canvas.getContext('2d');

        const datasets = SERIES.map((s) => {
            const colour = themeColour(s);
            let background = 'transparent';
            if (s.fill) {
                const g = ctx.createLinearGradient(0, 0, 0, canvas.clientHeight || 340);
                g.addColorStop(0, colour + '33');
                g.addColorStop(1, colour + '00');
                background = g;
            }
            return {
                label: s.label,
                data: values[s.key],
                hidden: hidden.has(s.key),
                borderColor: colour,
                backgroundColor: background,
                fill: !!s.fill,
                borderWidth: s.fill ? 3 : 2.25,
                tension: 0.35,
                cubicInterpolationMode: 'monotone',
                pointRadius: list.length > 20 ? 0 : 3,
                pointHoverRadius: 5,
                pointBackgroundColor: surface,
                pointBorderColor: colour,
                pointBorderWidth: 2,
            };
        });

        if (chart) chart.destroy();
        chart = new Chart(canvas, {
            type: 'line',
            data: { labels: list.map((p) => p.label), datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: reduced ? false : { duration: 600, easing: 'easeOutQuart' },
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F1B33', titleColor: '#fff', bodyColor: '#E9EFFA',
                        borderColor: 'rgba(255,255,255,.12)', borderWidth: 1, padding: 12, cornerRadius: 12,
                        titleFont: { family: 'Plus Jakarta Sans', weight: '700', size: 13 },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 12.5 },
                        boxPadding: 6, usePointStyle: true,
                        callbacks: { label: (c) => ` ${c.dataset.label}: ${c.parsed.y.toLocaleString('en-US')}` },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { color: line },
                        ticks: { color: mute, font: { family: 'Plus Jakarta Sans', size: 12 }, maxRotation: 0, autoSkipPadding: 12 },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: line },
                        border: { display: false },
                        ticks: { color: ink2, precision: 0, font: { family: 'Plus Jakarta Sans', size: 12 }, padding: 8 },
                    },
                },
            },
        });
    }

    segButtons.forEach((btn) => btn.addEventListener('click', () => {
        range = btn.dataset.range;
        segButtons.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
        draw();
    }));
    sourceEl.addEventListener('change', draw);
    document.addEventListener('acco:themechange', draw);
    draw();
})();
</script>
@endpush
