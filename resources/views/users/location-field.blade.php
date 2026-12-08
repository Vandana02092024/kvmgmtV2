@php
    $selectedLocations = old('name') !== null ? (array) old('location', []) : $assignedLocations;
    $locationError = $errors->first('location') ?: $errors->first('location.*');
@endphp
<div class="kv-user-field kv-user-location-field{{ $locationError ? ' has-error' : '' }}">
    <label for="user-access-locations">ASSIGNED LOCATIONS *</label>
    <select class="form-control kv-user-multiselect" id="user-access-locations" name="location[]" multiple data-placeholder="Select locations" aria-describedby="user-access-locations-help">
        @foreach($accessLocations as $id => $label)
            @if(in_array($id, $activeLocationIds) || in_array($id, $assignedLocations))
                <option value="{{ $id }}" @selected(in_array($id, $selectedLocations))>{{ $label }}</option>
            @endif
        @endforeach
    </select>
    <small id="user-access-locations-help">Select each location the user can access.</small>
    @if($locationError)
        <span class="help-block"><strong>{{ $locationError }}</strong></span>
    @endif
</div>
