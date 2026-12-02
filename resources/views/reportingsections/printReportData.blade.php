@extends('layouts.layout')

@section('content')
<style>
.kv-report-print { padding: 16px; }
.kv-report-print .table th, .kv-report-print .table td { white-space: normal; }
.kv-report-print .report-breakdown { margin-top: 20px; }
@media print {
    body * { visibility: hidden; }
    .kv-report-print, .kv-report-print * { visibility: visible; }
    .kv-report-print { position: absolute; inset: 0 auto auto 0; width: 100%; padding: 0; }
    .kv-report-print .report-print-actions, .kv-report-print .report-print-actions * { display: none; }
    .kv-report-print .table { font-size: 10px; }
    .kv-report-print tr { break-inside: avoid; }
}
</style>
<section class="kv-report-print">
    <div class="report-print-actions">
        <a class="btn btn-default" href="{{ route('reportingsection.index') }}">Back to reports</a>
        <button class="btn btn-primary" type="button" onclick="window.print()">Print / Save as PDF</button>
    </div>
    <h2>Sales report</h2>
    <p>{{ $start }} to {{ $end }}</p>
    @forelse($reportRows as $row)
        <section class="report-breakdown">
            <h3>{{ $row['sortBy'] }}</h3>
            <table class="table table-bordered">
                <thead><tr><th scope="col">Category</th>@foreach($allLocations as $store)<th scope="col">{{ $store->location }}</th>@endforeach</tr></thead>
                <tbody>
                    <tr><th scope="row">Sales total</th>@foreach($allLocations as $store)<td>{{ $row['location_'.$store->id] }}</td>@endforeach</tr>
                    @foreach($departmentArr as $department)
                        @foreach($$department as $id => $label)
                            @if($allLocations->contains(fn ($store) => isset($row['location_'.$store->id.'_'.$department][$id])))
                                <tr><th scope="row">{{ $department }}: {{ $label }}</th>
                                    @foreach($allLocations as $store)<td>{{ $row['location_'.$store->id.'_'.$department][$id] ?? '—' }}</td>@endforeach
                                </tr>
                            @endif
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </section>
    @empty
        <p>No records match these filters.</p>
    @endforelse
</section>
@endsection
