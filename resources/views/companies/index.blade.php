@extends('layouts.layout')

@section('content')
<section class="wrap">
    <div class="container-fluid">
        <div class="page-heading kv-page-hero">
            <h3 class="heading">
                <a class="v-btn v-btn-primary pull-right" href="{{ route('company.create') }}">Add Company</a>
                Companies
            </h3>
        </div>

        @if(session('message'))
            <div class="alert alert-success" role="status">{{ session('message') }}</div>
        @endif

        <div class="widget">
            <div class="widget-content table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr><th>Logo</th><th>Company name</th><th>Locations</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $company)
                            <tr>
                                <td>
                                    @if($logoUrl = $company->logoUrl())
                                        <img class="kv-company-logo-preview" src="{{ $logoUrl }}" alt="">
                                    @else
                                        <span class="text-muted">No logo</span>
                                    @endif
                                </td>
                                <th scope="row">{{ $company->name }}</th>
                                <td>{{ $company->locations->pluck('location')->sort()->implode(', ') ?: 'No locations assigned' }}</td>
                                <td><a href="{{ route('company.edit', $company) }}" aria-label="Edit {{ $company->name }}">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No companies have been added.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
