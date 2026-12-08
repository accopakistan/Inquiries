@props(['statuses' => [], 'projectTypes' => collect()])
<x-sheet id="acco-more-sheet" title="More">
    <ul class="acco-list">
        <li><a href="{{ route('most-important') }}"><span class="ic"><i class="bi bi-star"></i></span>Most important</a></li>
        <li><a href="{{ route('inquiries.byStatus') }}"><span class="ic"><i class="bi bi-kanban"></i></span>By status<small>{{ count($statuses) }}</small></a></li>
        <li><a href="{{ url('/project-type') }}"><span class="ic"><i class="bi bi-tags"></i></span>Categories<small>{{ count($projectTypes) }}</small></a></li>
    </ul>
    <div class="acco-list-group">Quotations</div>
    <ul class="acco-list">
        <li><a href="{{ route('house-construction-cost-calculator') }}"><span class="ic"><i class="bi bi-house"></i></span>House calculator</a></li>
        <li><a href="{{ route('commercial-plaza-cost-calculator') }}"><span class="ic"><i class="bi bi-buildings"></i></span>Plaza calculator</a></li>
        <li><a href="{{ route('hospital-design-quotation') }}"><span class="ic"><i class="bi bi-hospital"></i></span>Healthcare design</a></li>
    </ul>
    <div class="acco-list-group">Export</div>
    <ul class="acco-list">
        <li><a href="{{ route('inquiries.export') }}"><span class="ic"><i class="bi bi-filetype-csv"></i></span>All inquiries (CSV)</a></li>
        <li><a href="{{ route('inquiries.exportDateForm') }}"><span class="ic"><i class="bi bi-calendar-range"></i></span>Phone numbers by date</a></li>
        <li><a href="{{ route('inquiries.exportProjectTypeForm') }}"><span class="ic"><i class="bi bi-funnel"></i></span>By category (CSV)</a></li>
        <li><a href="{{ route('inquiries.exportStatusForm') }}"><span class="ic"><i class="bi bi-file-earmark-excel"></i></span>By status (Excel)</a></li>
    </ul>
    <div class="acco-list-group">Account</div>
    <ul class="acco-list">
        <li><button type="button" data-theme-toggle><span class="ic"><i class="bi bi-circle-half"></i></span>Appearance<small data-theme-label>Light</small></button></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="danger"><span class="ic"><i class="bi bi-box-arrow-right"></i></span>Sign out</button>
            </form>
        </li>
    </ul>
</x-sheet>

<x-sheet id="acco-search-sheet" title="Search">
    <form method="GET" action="{{ url('/inquiries') }}" role="search">
        <div class="acco-field" style="margin-bottom:12px">
            <label for="acco-search-mobile">Name, phone, email, location or ID</label>
            <input type="search" class="acco-input" id="acco-search-mobile" name="search" placeholder="e.g. 0300 or Lahore" autocomplete="off" enterkeyhint="search">
        </div>
        <button type="submit" class="acco-btn acco-btn-primary acco-btn-block"><i class="bi bi-search"></i>Search inquiries</button>
    </form>
</x-sheet>
