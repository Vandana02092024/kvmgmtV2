@extends('layouts.layout')

@section('content')
<style>
.kv-report-print { padding: 16px; }
.kv-report-print .report-print-header { position: static; width: auto; z-index: auto; }
.kv-report-print .table th, .kv-report-print .table td { white-space: normal; }
.kv-report-print .report-breakdown { margin-top: 20px; }
@media screen {
    .kv-report-print .report-print-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px 24px;
        padding: 16px 20px;
        border: 1px solid #d8e2ee;
        border-radius: 12px;
        background: #fff;
    }
    .kv-report-print .report-print-header h2 { margin: 0 0 4px; color: #183653; }
    .kv-report-print .report-print-header p { margin: 0; color: #425c79; }
    .kv-report-print .report-print-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-inline-start: auto;
    }
    .kv-report-print .report-print-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: var(--kv-text-body, 14px);
        font-weight: 700;
    }
    .kv-report-print .report-print-actions .btn:focus-visible {
        outline: 2px solid #2863a5;
        outline-offset: 2px;
    }
}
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
    <header class="report-print-header">
        <div>
            <h2>Sales report</h2>
            <p>{{ $start }} to {{ $end }}</p>
        </div>
        <div class="report-print-actions">
            <a class="btn btn-default" href="{{ route('reportingsection.index') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> BACK TO REPORTS</a>
            <button class="btn btn-primary" type="button" onclick="window.print()"><i class="fa fa-print" aria-hidden="true"></i> PRINT / SAVE AS PDF</button>
        </div>
    </header>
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
