@extends('reimbursements.claim-public-layout')
@section('title', $title)
@section('content')
<section class="kv-claim-result" aria-labelledby="claim-result-title">
    <div class="kv-claim-result-card{{ ($submitted ?? false) ? ' kv-claim-result-success' : '' }}">
        <span class="kv-claim-result-icon" aria-hidden="true">{{ ($submitted ?? false) ? '✓' : '!' }}</span>
        <h1 id="claim-result-title">{{ $title }}</h1>
        <p>{{ $message }}</p>
    </div>
</section>
@endsection
