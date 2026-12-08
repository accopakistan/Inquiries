{{-- Shared new / edit inquiry form.
     Needs $projectType (categories) and, when editing, $inquiry.
     Field names match InquiryController@store and @update. --}}
@php
    use App\Support\InquiryStatus;
    $inquiry = $inquiry ?? null;
    $editing = (bool) $inquiry;
    $v = fn ($field, $default = '') => old($field, $default);
    $status = $v('status', $inquiry->status ?? 'Received');
    $source = $v('source', $inquiry->source ?? '');
    $cred = (int) $v('credibility', $inquiry->credibility ?? 50);
    $date = $v('inquiry_date', $inquiry ? \Carbon\Carbon::parse($inquiry->date)->format('Y-m-d') : date('Y-m-d'));
    $email = $v('email', $inquiry->email ?? '');
    $hasQuote = $inquiry && $inquiry->quotation && $inquiry->quotation !== 'nofile.pdf';
    $hasDoc = $inquiry && $inquiry->document && $inquiry->document !== 'nofile.pdf';
    $cancel = $editing ? route('inquiry.view', $inquiry->id) : url('/inquiries');
@endphp

<form method="POST" action="{{ $editing ? url('/update-inquiry-data') : url('/add-inquiry') }}" enctype="multipart/form-data" class="inq-form" id="inquiry-form">
    @csrf
    @if($editing)<input type="hidden" name="id" value="{{ $inquiry->id }}">@endif

    <nav class="form-outline" aria-label="Form sections">
        <a href="#sec-client"><span>1</span>Client</a>
        <a href="#sec-project"><span>2</span>Project</a>
        <a href="#sec-status"><span>3</span>Status and source</a>
        <a href="#sec-notes"><span>4</span>Notes</a>
        <a href="#sec-files"><span>5</span>Files</a>
    </nav>

    <div class="form-sections">
        <section class="acco-card form-sec" id="sec-client" aria-labelledby="sec-client-h">
            <h2 id="sec-client-h">Client</h2>
            <x-field label="Client name" for="name" :required="true">
                <input type="text" class="acco-input" id="name" name="name" value="{{ $v('name', $inquiry->name ?? '') }}" placeholder="e.g. Bilal Hussain" autocomplete="off" required>
            </x-field>
            <div class="form-row">
                <x-field label="Phone" for="phone" :required="true" hint="Include the country code so WhatsApp links work.">
                    <input type="tel" class="acco-input" id="phone" name="phone" value="{{ $v('phone', $inquiry->phone ?? '') }}" placeholder="+92 300 1234567" inputmode="tel" autocomplete="off" required>
                </x-field>
                <x-field label="Email" for="email" hint="Optional.">
                    <input type="email" class="acco-input" id="email" name="email" value="{{ $email }}" placeholder="client@example.com" autocomplete="off">
                </x-field>
            </div>
        </section>

        <section class="acco-card form-sec" id="sec-project" aria-labelledby="sec-project-h">
            <h2 id="sec-project-h">Project</h2>
            <div class="form-row">
                <x-field label="Category" for="project_type" :required="true">
                    <select class="acco-input" id="project_type" name="project_type" required>
                        @unless($editing)<option value="">Choose a category</option>@endunless
                        @foreach($projectType as $item)
                            <option value="{{ $item->id }}" @selected((string) $v('project_type', $inquiry->project_type_id ?? '') === (string) $item->id)>{{ $item->title }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Date of inquiry" for="inquiry_date" :required="true">
                    <input type="date" class="acco-input" id="inquiry_date" name="inquiry_date" value="{{ $date }}" required>
                </x-field>
            </div>
            <x-field label="Area or location" for="area_location" name="location" :required="true">
                <input type="text" class="acco-input" id="area_location" name="location" value="{{ $v('location', $inquiry->location ?? '') }}" placeholder="e.g. DHA Phase 6, Lahore" required>
            </x-field>
            <x-field label="Project details" for="project_detail" :required="true" hint="Plot size, floors, scope and anything the client asked for.">
                <textarea class="acco-input" id="project_detail" name="project_detail" rows="5" placeholder="e.g. 10 marla double storey, grey structure plus finishing, 4 bedrooms" required>{{ $v('project_detail', $inquiry->description ?? '') }}</textarea>
            </x-field>
        </section>

        <section class="acco-card form-sec" id="sec-status" aria-labelledby="sec-status-h">
            <h2 id="sec-status-h">Status and source</h2>
            <fieldset class="acco-field">
                <legend>Status <span aria-hidden="true">*</span></legend>
                <div class="acco-chips choice">
                    @foreach(InquiryStatus::all() as $s)
                        <label class="acco-chip">
                            <input type="radio" name="status" value="{{ $s }}" @checked($status === $s) required>
                            <span class="chip-dot" style="background: {{ InquiryStatus::color($s) }}"></span>{{ $s }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <fieldset class="acco-field">
                <legend>Where did it come from?</legend>
                <div class="acco-chips choice">
                    @foreach(InquiryStatus::SOURCES as $s => $icon)
                        <label class="acco-chip">
                            <input type="radio" name="source" value="{{ $s }}" @checked($source === $s)>
                            <i class="bi {{ $icon }}"></i>{{ $s }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <div class="acco-field">
                <label for="credibility">Credibility <span aria-hidden="true">*</span></label>
                <div class="cred-input">
                    <input type="range" id="credibility" name="credibility" min="0" max="100" step="5" value="{{ $cred }}" required aria-describedby="cred-out">
                    <output id="cred-out" for="credibility"><b>{{ $cred }}%</b> <span>{{ InquiryStatus::credibility($cred)['label'] }}</span></output>
                </div>
                <span class="hint">How likely this client is to go ahead. 80% or more puts it on Most important.</span>
            </div>
        </section>

        <section class="acco-card form-sec" id="sec-notes" aria-labelledby="sec-notes-h">
            <h2 id="sec-notes-h">Notes</h2>
            <x-field label="Our response so far" for="response" hint="Optional. Left empty, it is saved as “Not contacted Yet.”">
                <textarea class="acco-input" id="response" name="response" rows="3" placeholder="e.g. Called on 8 Dec, shared the A category rate">{{ $v('response', $inquiry && $inquiry->response !== 'Not contacted Yet.' ? $inquiry->response : '') }}</textarea>
            </x-field>
        </section>

        <section class="acco-card form-sec" id="sec-files" aria-labelledby="sec-files-h">
            <h2 id="sec-files-h">Files</h2>
            <p class="sec-note">PDF only. {{ $editing ? 'Choosing a new file replaces the current one.' : 'You can add these later.' }}</p>
            <div class="form-row">
                @foreach([['client_documents', 'client_documents_file', 'Client document', $hasDoc ? $inquiry->document : null, 'documents'], ['quotation', 'quotation_file', 'Quotation', $hasQuote ? $inquiry->quotation : null, 'quotations']] as [$fname, $fid, $flabel, $current, $folder])
                    <div class="acco-field">
                        <span class="field-label">{{ $flabel }}</span>
                        <label class="drop" for="{{ $fid }}">
                            <input type="file" id="{{ $fid }}" name="{{ $fname }}" accept="application/pdf,.pdf" data-file-input>
                            <span class="drop-ic"><i class="bi bi-cloud-arrow-up"></i></span>
                            <span class="drop-text"><b data-file-name>{{ $current ? 'Replace file' : 'Choose a PDF' }}</b><span>or drop it here</span></span>
                        </label>
                        @if($current)<a href="@modernAsset($folder . '/' . $current)" target="_blank" rel="noopener" class="hint current-file"><i class="bi bi-file-earmark-pdf"></i> Current: {{ Str::limit($current, 40) }}</a>@endif
                    </div>
                @endforeach
            </div>
        </section>

        <div class="save-bar">
            <span class="save-hint"><i class="bi bi-info-circle"></i>Fields marked * are required</span>
            <a href="{{ $cancel }}" class="acco-btn">Cancel</a>
            <button type="submit" class="acco-btn acco-btn-primary"><i class="bi bi-check-lg"></i>{{ $editing ? 'Save changes' : 'Save inquiry' }}</button>
        </div>
    </div>
</form>

@push('scripts')
<script>
(function () {
    const levels = @json(InquiryStatus::CREDIBILITY);
    const range = document.getElementById('credibility');
    const out = document.getElementById('cred-out');
    const paint = () => {
        const v = +range.value;
        let level = levels[0];
        levels.forEach((l) => { if (v >= l[0]) level = l; });
        out.innerHTML = '';
        const b = document.createElement('b'); b.textContent = v + '%';
        const s = document.createElement('span'); s.textContent = ' ' + level[1];
        out.append(b, s);
        range.style.setProperty('--pct', v + '%');
        range.style.setProperty('--cc', level[2]);
    };
    range.addEventListener('input', paint);
    paint();

    document.querySelectorAll('[data-file-input]').forEach((input) => {
        const drop = input.closest('.drop');
        const name = drop.querySelector('[data-file-name]');
        input.addEventListener('change', () => {
            const f = input.files[0];
            name.textContent = f ? f.name : 'Choose a PDF';
            drop.classList.toggle('has-file', !!f);
        });
        ['dragenter', 'dragover'].forEach((t) => drop.addEventListener(t, (e) => { e.preventDefault(); drop.classList.add('drag'); }));
        ['dragleave', 'drop'].forEach((t) => drop.addEventListener(t, () => drop.classList.remove('drag')));
        drop.addEventListener('drop', (e) => {
            e.preventDefault();
            if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; input.dispatchEvent(new Event('change')); }
        });
    });
})();
</script>
@endpush
