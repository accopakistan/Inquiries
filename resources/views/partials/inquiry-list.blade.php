{{-- Shared inquiry list: a table from 992px, tappable cards below.
     Needs $data (a paginator or collection). Optional: $emptyTitle, $emptyText. --}}
@php use App\Support\InquiryStatus; @endphp

@if($data->isEmpty())
    <div class="acco-card">
        <x-empty-state icon="bi-search" :title="$emptyTitle ?? 'No inquiries found'" :text="$emptyText ?? 'Try another search or clear the filters.'" />
    </div>
@else
    <div class="acco-card list-card only-wide">
        <div class="table-scroll">
            <table class="acco-table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Client</th>
                        <th scope="col">Contact</th>
                        <th scope="col" class="col-cat">Category</th>
                        <th scope="col">Status</th>
                        <th scope="col">Credibility</th>
                        <th scope="col">Date</th>
                        <th scope="col" class="t-act"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        @php
                            $cred = InquiryStatus::credibility($item->credibility);
                            $digits = InquiryStatus::phoneDigits($item->phone);
                            $hasDoc = $item->document && $item->document !== 'nofile.pdf';
                            $hasQuote = $item->quotation && $item->quotation !== 'nofile.pdf';
                        @endphp
                        <tr class="row-status" style="--sc: {{ InquiryStatus::color($item->status) }}">
                            <td class="t-id">#{{ $item->id }}</td>
                            <td class="t-client">
                                <a href="{{ route('inquiry.view', $item->id) }}" class="row-link" target="_blank" rel="noopener">{{ $item->name }}</a>
                                <span>{{ $item->projectType->title ?? 'No category' }}{{ $item->location ? ' · ' . $item->location : '' }}</span>
                            </td>
                            <td class="t-contact">
                                @if($item->source)<i class="bi {{ InquiryStatus::sourceIcon($item->source) }}" title="Source: {{ $item->source }}" aria-label="Source: {{ $item->source }}"></i>@endif
                                <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener" title="Chat on WhatsApp">{{ $item->phone }}</a>
                                @if($item->phone)
                                    <button type="button" class="copy-btn" data-copy="{{ $item->phone }}" title="Copy number" aria-label="Copy {{ $item->phone }}"><i class="bi bi-copy"></i></button>
                                @endif
                            </td>
                            <td class="col-cat">{{ $item->projectType->title ?? '—' }}</td>
                            <td><x-status-pill :status="$item->status" /></td>
                            <td>
                                <span class="cred" title="{{ $cred['label'] }}">
                                    <span class="cred-track"><i style="width: {{ (int) $item->credibility }}%; background: {{ $cred['color'] }}"></i></span>
                                    {{ (int) $item->credibility }}%
                                </span>
                            </td>
                            <td class="t-date">{{ \Carbon\Carbon::parse($item->date)->format('j M y') }}@if($hasQuote || $hasDoc)<i class="bi bi-paperclip has-files" title="Has files" aria-label="Has files"></i>@endif</td>
                            <td class="t-act">
                                <div class="t-actions">
                                    <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener" class="ra wa" title="WhatsApp" aria-label="WhatsApp {{ $item->name }}"><i class="bi bi-whatsapp"></i></a>
                                    <a href="{{ url('/update-inquiry-data', $item->id) }}" class="ra" title="Edit" aria-label="Edit {{ $item->name }}"><i class="bi bi-pencil"></i></a>
                                    <div class="dropdown">
                                        <button type="button" class="ra" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-label="More actions for {{ $item->name }}"><i class="bi bi-three-dots"></i></button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('inquiry.view', $item->id) }}" target="_blank" rel="noopener"><i class="bi bi-eye me-2"></i>Open</a></li>
                                            <li><a class="dropdown-item" href="{{ route('followup', $item->id) }}"><i class="bi bi-chat-left-text me-2"></i>Follow-ups</a></li>
                                            <li><a class="dropdown-item" href="{{ route('inquiry.quotation', $item->id) }}"><i class="bi bi-file-earmark-text me-2"></i>Prepare quotation</a></li>
                                            @if($hasQuote)<li><a class="dropdown-item" href="@modernAsset('quotations/' . $item->quotation)" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf me-2"></i>Quotation PDF</a></li>@endif
                                            @if($hasDoc)<li><a class="dropdown-item" href="@modernAsset('documents/' . $item->document)" target="_blank" rel="noopener"><i class="bi bi-paperclip me-2"></i>Client document</a></li>@endif
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('inquiries.destroy', $item->id) }}" method="POST" data-confirm="Delete inquiry #{{ $item->id }}?" data-confirm-text="{{ $item->name }} and its files will be removed. This cannot be undone.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <ul class="inq-cards only-narrow">
        @foreach($data as $item)
            <li>
                {{-- The name link stretches over the whole card, so the card stays one tap
                     target while the copy button above it keeps working on its own. --}}
                <div class="inq-card" style="--sc: {{ InquiryStatus::color($item->status) }}">
                    <span class="inq-top">
                        <span class="acco-avatar sm">{{ InquiryStatus::initials($item->name) }}</span>
                        <span class="inq-main">
                            <a href="{{ route('inquiry.view', $item->id) }}" class="inq-link" target="_blank" rel="noopener"><b>{{ $item->name }}</b></a>
                            <span>{{ $item->projectType->title ?? 'No category' }}{{ $item->location ? ' · ' . $item->location : '' }}</span>
                        </span>
                        <i class="bi bi-chevron-right inq-chev" aria-hidden="true"></i>
                    </span>
                    @if($item->phone)
                        <span class="inq-phone">
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            <span class="num">{{ $item->phone }}</span>
                            <button type="button" class="copy-btn" data-copy="{{ $item->phone }}" aria-label="Copy {{ $item->phone }}"><i class="bi bi-copy"></i><span>Copy</span></button>
                        </span>
                    @endif
                    <span class="inq-bottom">
                        <x-status-pill :status="$item->status" />
                        <span class="inq-meta">#{{ $item->id }} · {{ \Carbon\Carbon::parse($item->date)->format('d M') }} · {{ (int) $item->credibility }}%</span>
                    </span>
                </div>
            </li>
        @endforeach
    </ul>
@endif

@if(method_exists($data, 'links') && $data->hasPages())
    <nav class="list-pager" aria-label="Pages">
        <span class="pager-info">{{ number_format($data->firstItem()) }}–{{ number_format($data->lastItem()) }} of {{ number_format($data->total()) }}</span>
        {{ $data->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
    </nav>
@endif
