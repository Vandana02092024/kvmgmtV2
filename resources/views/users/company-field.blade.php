@if($companies !== null)
    @php($selectedCompany = old('company_id', $assignedCompany))
    <div class="kv-user-field @error('company_id') has-error @enderror">
        <label for="user-company">COMPANY</label>
        <select class="form-control" id="user-company" name="company_id">
            <option value="">No company assigned</option>
            @foreach($companies as $companyId => $companyName)
                <option value="{{ $companyId }}" @selected(is_scalar($selectedCompany) && (string) $selectedCompany === (string) $companyId)>{{ $companyName }}</option>
            @endforeach
        </select>
        @error('company_id') <span class="help-block"><strong>{{ $message }}</strong></span> @enderror
    </div>
@endif
