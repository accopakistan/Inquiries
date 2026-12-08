{{-- filepath: resources/views/today-followup.blade.php --}}
@extends('layout.master')

@section('title', 'Follow-ups today')

@section('content')
@php
    use App\Support\InquiryStatus;
    $sorted = $followups->sortBy('followup_date')->values();
    $now = now();
@endphp

<x-page-header title="Follow-ups today" :subtitle="now()->format('l j F') . ' · ' . $followups->count() . ' ' . Str::plural('follow-up', $followups->count())" />

@if(session('success'))
    <div class="acco-flash" role="status"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
@endif

@if($sorted->isEmpty())
    <div class="acco-card">
        <x-empty-state icon="bi-calendar2-check" title="Nothing scheduled today" text="Follow-ups logged with today's date show here, in time order.">
            <a href="{{ url('/inquiries') }}" class="acco-btn"><i class="bi bi-inboxes"></i>Go to inquiries</a>
        </x-empty-state>
    </div>
@else
    <ol class="acco-card schedule">
        @foreach($sorted as $f)
            @php
                $time = \Carbon\Carbon::parse($f->followup_date);
                $c = InquiryStatus::contact($f->type_of_contact);
                $inq = $f->inquiry;
                $past = $time->lt($now);
            @endphp
            <li class="sched-item {{ $past ? 'is-past' : '' }}">
                <div class="sched-time"><b>{{ $time->format('g:i') }}</b><span>{{ $time->format('A') }}</span></div>
                <span class="fu-ic" style="--c: {{ $c['color'] }}" title="{{ $c['label'] }}"><i class="bi {{ $c['icon'] }}"></i></span>
                <div class="sched-body">
                    @if($inq)
                        <a href="{{ route('inquiry.view', $inq->id) }}" class="sched-name" target="_blank" rel="noopener">{{ $inq->name }}</a>
                        <span class="sched-meta">#{{ $inq->id }} · {{ $inq->projectType->title ?? 'No category' }} · {{ $c['label'] }}</span>
                    @else
                        <span class="sched-name muted">Deleted inquiry</span>
                        <span class="sched-meta">{{ $c['label'] }}</span>
                    @endif
                    @if($f->remarks)<p>{{ $f->remarks }}</p>@endif
                </div>
                @if($inq)
                    <div class="sched-actions">
                        <a href="https://wa.me/{{ InquiryStatus::phoneDigits($inq->phone) }}" target="_blank" rel="noopener" class="ra wa" aria-label="WhatsApp {{ $inq->name }}" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="tel:{{ InquiryStatus::phoneDigits($inq->phone) }}" class="ra" aria-label="Call {{ $inq->name }}" title="Call {{ $inq->phone }}"><i class="bi bi-telephone"></i></a>
                        <a href="{{ route('followups.create', $inq->id) }}" class="ra" aria-label="Log a follow-up for {{ $inq->name }}" title="Log follow-up"><i class="bi bi-plus-lg"></i></a>
                    </div>
                @endif
            </li>
        @endforeach
    </ol>
@endif
@endsection
