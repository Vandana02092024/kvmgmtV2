@extends('layouts.layout')

@section('content')
@php($canModifyCompany = Auth::user()->role === 'Owner')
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
        @error('company_delete')
            <div class="alert alert-danger" role="alert">{{ $message }}</div>
        @enderror

        <div class="widget">
            <div class="widget-content table-responsive">
                <table class="table table-striped kv-company-table">
                    <thead>
                        <tr>
                            <th scope="col">Company name</th>
                            <th scope="col" class="kv-company-logo-column">Logo</th>
                            @if($canModifyCompany)<th scope="col" class="kv-company-actions-column">Actions</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $company)
                            <tr>
                                <th scope="row">{{ $company->name }}</th>
                                <td>
                                    @if($logoUrl = $company->logoUrl())
                                        <img class="kv-company-logo-preview" src="{{ $logoUrl }}" alt="">
                                    @else
                                        <span class="text-muted">No logo</span>
                                    @endif
                                </td>
                                @if($canModifyCompany)
                                    <td>
                                        <div class="kv-company-actions">
                                            <a class="kv-company-action" href="{{ route('company.edit', $company) }}" aria-label="Edit {{ $company->name }}" title="Edit company">
                                                <i class="fa fa-pencil" aria-hidden="true"></i>
                                            </a>
                                            <form method="POST" action="{{ route('company.destroy', $company) }}" onsubmit="return confirm('Delete this company?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="kv-company-action kv-company-delete" aria-label="Delete {{ $company->name }}" title="Delete company">
                                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ $canModifyCompany ? 3 : 2 }}">No companies have been added.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
