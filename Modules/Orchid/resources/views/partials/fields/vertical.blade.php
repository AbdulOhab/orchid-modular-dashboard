<div class="form-group">
    @if($field->has('title'))
        <label for="{{ $field->get('id') }}" class="form-label text-balance">
            {{ $field->get('title') }}

            @if($field->get('required', false) && $field->get('showRequiredMark', true))
                <sup class="text-danger">*</sup>
            @endif

            <x-orchid-popover :content="$field->get('popover', '')"/>
        </label>
    @endif

    {!! $slot !!}

    @php
        // Retrieve all errors and check for 'default' key
        $allErrors = collect($errors->getMessages());
        $defaultErrors = $allErrors->get('default');

        if ($defaultErrors !== null) {
            $errors = new \Illuminate\Support\MessageBag(['default' => $defaultErrors]);
        }
    @endphp

    @if($errors->has($field->getOldName()))
        <div class="invalid-feedback d-block text-balance">
            <small>{{ $errors->first($field->getOldName()) }}</small>
        </div>
    @elseif($field->has('help'))
        <small class="form-text text-muted">
            {!! $field->get('help') !!}
        </small>
    @endif
</div>

@if($field->get('hr'))
    <div class="line line-dashed border-bottom my-3"></div>
@endisset
