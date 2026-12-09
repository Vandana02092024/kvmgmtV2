@extends('layouts.layout')

@section('content')
<section class="wrap">
    <div class="container-fluid">
        <div class="page-heading kv-page-hero">
            <h3 class="heading">
                <a class="v-btn v-btn-primary pull-right" href="{{ route('company.index') }}">Back</a>
                {{ $company->exists ? 'Edit Company' : 'Add Company' }}
            </h3>
        </div>

        <div class="widget kv-company-form">
            <div class="widget-content">
                <form method="POST" enctype="multipart/form-data" action="{{ $company->exists ? route('company.update', $company) : route('company.store') }}">
                    @csrf
                    @if($company->exists)
                        @method('PUT')
                    @endif
                    <div class="form-group @error('name') has-error @enderror">
                        <label for="company-name">Company name *</label>
                        <input class="form-control" id="company-name" name="name" value="{{ old('name', $company->name) }}" maxlength="120" required>
                        @error('name') <span class="help-block">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group @error('logo') has-error @enderror">
                        <label for="company-logo">Company logo</label>
                        @if($logoUrl = $company->logoUrl())
                            <div><img class="kv-company-logo-preview" src="{{ $logoUrl }}" alt="Current logo"></div>
                        @endif
                        <input type="file" id="company-logo" name="logo" accept="image/png,image/jpeg,image/webp" aria-describedby="company-logo-help">
                        <span class="help-block" id="company-logo-help">PNG, JPG or WebP up to 2 MB and 2,000 × 2,000 pixels.</span>
                        @error('logo') <span class="help-block">{{ $message }}</span> @enderror
                    </div>
                    {{-- Location-based company assignment is paused. Assign companies in Settings > Users.
                    @php
                        $selectedLocations = old('name') !== null
                            ? (array) old('locations', [])
                            : $locations->filter(fn ($location) => $company->exists && (int) $location->company_id === (int) $company->id)->pluck('id')->all();
                    @endphp
                    <fieldset class="form-group {{ $errors->has('locations') || $errors->has('locations.*') ? 'has-error' : '' }}">
                        <legend>Locations</legend>
                        <p class="help-block">Users see this company’s name and logo when they work in a selected location.</p>
                        <div class="kv-company-location-list">
                            @forelse($locations as $location)
                                <label class="kv-company-location">
                                    <input type="checkbox" name="locations[]" value="{{ $location->id }}" @checked(in_array($location->id, $selectedLocations))>
                                    <span>{{ $location->location }} @if($location->location_code)<small>({{ $location->location_code }})</small>@endif
                                        @if((string) $location->status !== '1') <small>Archived</small> @endif
                                    </span>
                                </label>
                            @empty
                                <p>No unassigned active locations are available.</p>
                            @endforelse
                        </div>
                        @if($locationError = $errors->first('locations') ?: $errors->first('locations.*'))
                            <span class="help-block">{{ $locationError }}</span>
                        @endif
                    </fieldset>
                    --}}
                    <button class="v-btn v-btn-primary" type="submit">Save Company</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
