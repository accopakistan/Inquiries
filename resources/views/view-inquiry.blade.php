{{-- filepath: resources/views/view-inquiry.blade.php --}}
@extends('layout.master')

@section('title', $inquiry->name)
@section('back', url('/inquiries'))

@section('content')
@php
    use App\Support\InquiryStatus;
    $quotePages = \App\Support\QuotationPages::PAGES;
    $quotePage = \App\Support\QuotationPages::forCategory(optional($inquiry->projectType)->title);
    $digits = InquiryStatus::phoneDigits($inquiry->phone);
    $cred = InquiryStatus::credibility($inquiry->credibility);
    $credValue = (int) ($inquiry->credibility ?? 0);
    $hasQuote = $inquiry->quotation && $inquiry->quotation !== 'nofile.pdf';
    $hasDoc = $inquiry->document && $inquiry->document !== 'nofile.pdf';
    $fileCount = (int) $hasQuote + (int) $hasDoc;
    $followups = $inquiry->followups;
    $email = $inquiry->email && $inquiry->email !== 'admin@email.com' ? $inquiry->email : null;
@endphp

<header class="detail-head">
    <span class="acco-avatar lg" aria-hidden="true">{{ InquiryStatus::initials($inquiry->name) }}</span>
    <div class="detail-title">
        <h1>{{ $inquiry->name }}</h1>
        <p>#{{ $inquiry->id }} · {{ $inquiry->projectType->title ?? 'No category' }}{{ $inquiry->location ? ' · ' . $inquiry->location : '' }}</p>
        <x-status-pill :status="$inquiry->status" />
    </div>
    <div class="detail-actions">
        <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener" class="acco-btn"><i class="bi bi-whatsapp wa-ink"></i>WhatsApp</a>
        <button type="button" class="acco-btn" data-sheet-open="followup-sheet"><i class="bi bi-chat-left-text"></i>Add follow-up</button>
        <div class="split">
            <a href="{{ route('inquiry.quotation', $inquiry->id) }}" class="acco-btn acco-btn-primary"
               title="{{ $quotePage ? 'Opens the ' . strtolower($quotePages[$quotePage]['label']) . ' quotation with this inquiry filled in' : 'Choose which quotation to prepare' }}">
                <i class="bi bi-file-earmark-text"></i>Prepare quotation{{ $quotePage ? ' · ' . $quotePages[$quotePage]['short'] : '' }}
            </a>
            <button type="button" class="acco-btn acco-btn-primary split-caret" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Choose quotation type"><i class="bi bi-chevron-down"></i></button>
            <ul class="dropdown-menu dropdown-menu-end">
                @foreach($quotePages as $key => $p)
                    <li><a class="dropdown-item" href="{{ route('inquiry.quotation', ['id' => $inquiry->id, 'page' => $key]) }}"><i class="bi {{ $p['icon'] }} me-2"></i>{{ $p['label'] }} quotation</a></li>
                @endforeach
            </ul>
        </div>
        <div class="dropdown">
            <button type="button" class="acco-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions"><i class="bi bi-three-dots"></i></button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ url('/update-inquiry-data', $inquiry->id) }}"><i class="bi bi-pencil me-2"></i>Edit inquiry</a></li>
                <li><a class="dropdown-item" href="{{ route('followup', $inquiry->id) }}"><i class="bi bi-clock-history me-2"></i>Full follow-up log</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('inquiries.destroy', $inquiry->id) }}" method="POST" data-confirm="Delete inquiry #{{ $inquiry->id }}?" data-confirm-text="{{ $inquiry->name }}, its follow-ups and its files will be removed. This cannot be undone.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete inquiry</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

@if(session('success'))
    <div class="acco-flash" role="status"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
@endif

<div class="detail-grid">
    <div class="detail-main">
        <div class="acco-tabs" role="tablist" aria-label="Inquiry sections" data-tabs>
            <button type="button" role="tab" id="tab-overview" aria-controls="panel-overview" aria-selected="true">Overview</button>
            <button type="button" role="tab" id="tab-followups" aria-controls="panel-followups" aria-selected="false" tabindex="-1">Follow-ups <small>{{ $followups->count() }}</small></button>
            <button type="button" role="tab" id="tab-files" aria-controls="panel-files" aria-selected="false" tabindex="-1">Files <small>{{ $fileCount }}</small></button>
        </div>

        <section role="tabpanel" id="panel-overview" aria-labelledby="tab-overview" class="tab-panel">
            <div class="acco-card prose-card">
                <h2>Project</h2>
                <p>{!! nl2br(e($inquiry->description ?: 'No project details recorded.')) !!}</p>
                <h2>Our response</h2>
                <p>{!! nl2br(e($inquiry->response ?: 'No response logged yet.')) !!}</p>
            </div>

            <div class="acco-card">
                <div class="card-head">
                    <h2>Recent activity</h2>
                    @if($followups->count())<button type="button" class="link-btn" data-tab-go="tab-followups">All {{ $followups->count() }}</button>@endif
                </div>
                @if($followups->isEmpty())
                    <x-empty-state icon="bi-chat-square-dots" title="No follow-ups yet" text="Log your first call, message or meeting with this client.">
                        <button type="button" class="acco-btn acco-btn-primary" data-sheet-open="followup-sheet"><i class="bi bi-plus-lg"></i>Add follow-up</button>
                    </x-empty-state>
                @else
                    @include('partials.followup-timeline', ['items' => $followups->take(3)])
                @endif
            </div>
        </section>

        <section role="tabpanel" id="panel-followups" aria-labelledby="tab-followups" class="tab-panel" hidden>
            <div class="acco-card">
                <div class="card-head">
                    <h2>Follow-ups</h2>
                    <a href="{{ route('followup', $inquiry->id) }}" class="link-btn">Full log</a>
                </div>
                @if($followups->isEmpty())
                    <x-empty-state icon="bi-chat-square-dots" title="No follow-ups yet" text="Log your first call, message or meeting with this client." />
                @else
                    @include('partials.followup-timeline', ['items' => $followups])
                @endif
                <div class="card-foot"><button type="button" class="acco-btn acco-btn-primary" data-sheet-open="followup-sheet"><i class="bi bi-plus-lg"></i>Add follow-up</button></div>
            </div>
        </section>

        <section role="tabpanel" id="panel-files" aria-labelledby="tab-files" class="tab-panel" hidden>
            @foreach([['Quotation', 'quotations', $inquiry->quotation, $hasQuote, 'No quotation PDF uploaded yet.'], ['Client document', 'documents', $inquiry->document, $hasDoc, 'The client has not sent a document yet.']] as [$label, $folder, $file, $has, $none])
                <div class="acco-card file-card">
                    <div class="file-head">
                        <span class="file-ic"><i class="bi bi-file-earmark-pdf"></i></span>
                        <div class="file-name"><b>{{ $label }}</b><span>{{ $has ? $file : $none }}</span></div>
                        @if($has)<a href="@modernAsset($folder . '/' . $file)" target="_blank" rel="noopener" class="acco-btn"><i class="bi bi-box-arrow-up-right"></i>Open</a>@endif
                    </div>
                    @if($has)
                        <iframe src="@modernAsset($folder . '/' . $file)" title="{{ $label }} preview" class="file-preview" loading="lazy"></iframe>
                    @endif
                </div>
            @endforeach
            <p class="page-note"><i class="bi bi-info-circle"></i>To add or replace a file, <a href="{{ url('/update-inquiry-data', $inquiry->id) }}">edit the inquiry</a>.</p>
        </section>
    </div>

    <aside class="detail-side">
        <div class="acco-card">
            <div class="card-head"><h2>Details</h2><a href="{{ url('/update-inquiry-data', $inquiry->id) }}" class="link-btn">Edit</a></div>
            <dl class="facts">
                <dt>Phone</dt><dd><a href="tel:{{ $digits }}">{{ $inquiry->phone }}</a></dd>
                <dt>Email</dt><dd>@if($email)<a href="mailto:{{ $email }}">{{ $email }}</a>@else<span class="muted">Not given</span>@endif</dd>
                <dt>Category</dt><dd>{{ $inquiry->projectType->title ?? 'No category' }}</dd>
                <dt>Location</dt><dd>{{ $inquiry->location ?: '—' }}</dd>
                <dt>Source</dt><dd>@if($inquiry->source)<i class="bi {{ InquiryStatus::sourceIcon($inquiry->source) }} me-1"></i>{{ $inquiry->source }}@else<span class="muted">Not recorded</span>@endif</dd>
                <dt>Received</dt><dd>{{ \Carbon\Carbon::parse($inquiry->date)->format('j M Y') }}</dd>
            </dl>
        </div>
        <div class="acco-card cred-card">
            <div class="card-head"><h2>Credibility</h2><b class="cred-value">{{ $credValue }}%</b></div>
            <div class="cred-scale" aria-label="Credibility {{ $credValue }}%, {{ $cred['label'] }}">
                @foreach(InquiryStatus::CREDIBILITY as [$min, $label])
                    <span class="{{ $cred['label'] === $label ? 'on' : '' }}">{{ $label }}</span>
                @endforeach
            </div>
            <div class="cred-bar"><i style="width: {{ $credValue }}%; background: {{ $cred['color'] }}"></i></div>
        </div>
    </aside>
</div>

<nav class="detail-actionbar acco-mobile-only" aria-label="Quick actions">
    <a href="tel:{{ $digits }}"><i class="bi bi-telephone"></i>Call</a>
    <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener" class="wa"><i class="bi bi-whatsapp"></i>WhatsApp</a>
    <button type="button" data-sheet-open="followup-sheet"><i class="bi bi-chat-left-text"></i>Follow-up</button>
    <a href="{{ route('inquiry.quotation', $inquiry->id) }}"><i class="bi bi-file-earmark-text"></i>Quote</a>
</nav>

<x-sheet id="followup-sheet" title="Add follow-up">
    @include('partials.followup-form', ['inquiry' => $inquiry])
</x-sheet>
@endsection

@if($errors->hasAny(['type_of_contact', 'followup_date', 'remarks']))
    @push('scripts')
        <script>window.ACCO && ACCO.openSheet('followup-sheet');</script>
    @endpush
@endif
