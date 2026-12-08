{{-- Add-follow-up form. Needs $inquiry. Field names match FollowupController@store. --}}
@php $selected = old('type_of_contact', 'phone'); @endphp
<form action="{{ route('followups.store', $inquiry->id) }}" method="POST" class="followup-form">
    @csrf
    <fieldset class="acco-field">
        <legend>How did you contact them? <span aria-hidden="true">*</span></legend>
        <div class="acco-chips choice">
            @foreach(\App\Support\InquiryStatus::CONTACTS as $value => [$label, $icon])
                <label class="acco-chip">
                    <input type="radio" name="type_of_contact" value="{{ $value }}" @checked($selected === $value) required>
                    <i class="bi {{ $icon }}"></i>{{ $label }}
                </label>
            @endforeach
        </div>
        @error('type_of_contact')<span class="err" role="alert">{{ $message }}</span>@enderror
    </fieldset>

    <x-field label="Date and time" for="followup_date-{{ $inquiry->id }}" name="followup_date" :required="true">
        <input type="datetime-local" name="followup_date" id="followup_date-{{ $inquiry->id }}" class="acco-input" value="{{ old('followup_date', now()->format('Y-m-d\TH:i')) }}" required>
    </x-field>

    <x-field label="What was discussed" for="remarks-{{ $inquiry->id }}" name="remarks" hint="Key points, what the client asked for, and the next step.">
        <textarea name="remarks" id="remarks-{{ $inquiry->id }}" class="acco-input" rows="4" placeholder="e.g. Confirmed 10 marla, 2 floors. Send A and B category rates by Friday.">{{ old('remarks') }}</textarea>
    </x-field>

    <div class="form-actions">
        <button type="submit" class="acco-btn acco-btn-primary"><i class="bi bi-check-lg"></i>Save follow-up</button>
        @isset($cancelUrl)
            <a href="{{ $cancelUrl }}" class="acco-btn">Cancel</a>
        @else
            <button type="button" class="acco-btn" data-sheet-close>Cancel</button>
        @endisset
    </div>
</form>
