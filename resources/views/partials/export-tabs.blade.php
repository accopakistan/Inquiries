{{-- Switch between the four export options. --}}
<nav class="acco-chips chip-scroll" aria-label="Export options">
    <a href="{{ route('inquiries.export') }}" class="acco-chip"><i class="bi bi-filetype-csv"></i>All inquiries</a>
    <a href="{{ route('inquiries.exportDateForm') }}" class="acco-chip {{ request()->is('inquiries/export-date') ? 'active' : '' }}"><i class="bi bi-calendar-range"></i>Phone numbers by date</a>
    <a href="{{ route('inquiries.exportProjectTypeForm') }}" class="acco-chip {{ request()->is('inquiries/export-project-type') ? 'active' : '' }}"><i class="bi bi-funnel"></i>By category</a>
    <a href="{{ route('inquiries.exportStatusForm') }}" class="acco-chip {{ request()->is('inquiries/export-status') ? 'active' : '' }}"><i class="bi bi-file-earmark-excel"></i>By status</a>
</nav>
