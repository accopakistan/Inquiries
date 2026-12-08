{{-- Follow-up timeline. Needs $items (follow-ups, newest first). --}}
<ol class="timeline">
    @foreach($items as $f)
        @php
            $c = \App\Support\InquiryStatus::contact($f->type_of_contact);
            $when = \Carbon\Carbon::parse($f->followup_date);
        @endphp
        <li class="tl-item" style="--c: {{ $c['color'] }}">
            <span class="tl-dot" aria-hidden="true"><i class="bi {{ $c['icon'] }}"></i></span>
            <div class="tl-body">
                <div class="tl-head">
                    <b>{{ $c['label'] }}</b>
                    <time datetime="{{ $when->toIso8601String() }}">{{ $when->isToday() ? 'Today' : ($when->isYesterday() ? 'Yesterday' : $when->format('j M Y')) }}, {{ $when->format('g:i A') }}</time>
                </div>
                <p>{{ $f->remarks ?: 'No notes recorded.' }}</p>
            </div>
        </li>
    @endforeach
</ol>
