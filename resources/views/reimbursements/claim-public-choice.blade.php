<div class="kv-claim-grid-field form-group" role="group" aria-labelledby="{{ $field }}_label">
    <label id="{{ $field }}_label">{{ $label }} @if($required ?? true)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
    <div class="kv-claim-options {{ in_array($field, ['item', 'compensation'], true) ? 'kv-claim-options-paired' : '' }}">
    @foreach($options as $key => $option)
        <label class="radio-inline" for="{{ $field }}_{{ $key }}"><input type="radio" id="{{ $field }}_{{ $key }}" name="{{ $field }}" value="{{ $key }}" @checked((string) $claimValue($field) === (string) $key) @disabled($locked ?? false) @required(($required ?? true) && !($locked ?? false))>{{ $option }}</label>
    @endforeach
    </div>
</div>
