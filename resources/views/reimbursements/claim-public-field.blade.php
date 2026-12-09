<div class="kv-claim-grid-field form-group">
    <label for="{{ $field }}">{{ $label }} @if($required ?? false)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
    <input type="{{ $type ?? 'text' }}" id="{{ $field }}" class="form-control" name="{{ $field }}" value="{{ $value ?? $claimValue($field) }}" @disabled($locked ?? false) @if($readonly ?? false) readonly aria-readonly="true" @endif maxlength="{{ $maxlength ?? 50 }}" @if(($type ?? '') === 'date') max="{{ now()->format('Y-m-d') }}" @endif @required(($required ?? false) && !($locked ?? false))>
</div>
