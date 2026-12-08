@extends('layouts.layout')

@section('content')


<style>
    #example_filter {
        display: none;
    }

    /* Keep the Show Entries and date filters on one line */
    .kv-sales-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 15px;
        margin: 10px 0 10px 0;
    }

    .kv-sales-toolbar .kv-sales-length {
        flex: 0 0 auto;
        width: auto;
    }

    .kv-sales-toolbar .kv-sales-filters {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex: 1;
        min-width: 0;
    }

    .kv-sales-toolbar .kv-sales-filters input {
        height: 40px;
        margin: 0;
        box-sizing: border-box;
    }

    #report_date_range {
        width: 160px;
        min-width: 150px;
    }

    #search {
        width: 180px;
        min-width: 120px;
    }

    #searchButton {
        cursor: pointer;
        font-size: calc((20px + var(--kv-text-growth, 0px)) * var(--app-font-scale, 1));
        padding: 5px;
        border: 0;
        background: transparent;
        color: inherit;
    }
    #searchButton { min-height: 36px; padding: 7px 14px; border: 1px solid #193d66; border-radius: 6px; color: #fff; background: #193d66; font-size: var(--kv-text-body, 13px); font-weight: 700; white-space: nowrap; }
    #searchButton:hover { background: #24537f; }

    /* Keep DataTables Show Entries on one line */
    #example_length {
        white-space: nowrap;
        margin: 0;
    }

    #example_length label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        white-space: nowrap;
        font-weight: normal;
    }

    #example_length select {
        display: inline-block;
        width: auto;
        min-width: 90px;
        margin: 0;
    }

    .pagination {
        float: right;
        margin: -25px 0 !important;
    }

    @media (max-width: 900px) {
        .kv-sales-toolbar {
            flex-wrap: wrap;
        }

        .kv-sales-toolbar .kv-sales-filters {
            flex-wrap: wrap;
            justify-content: flex-start;
        }
    }
</style>


<section id="dashboard-page" class="wrap">
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="page-heading kv-page-hero kv-sales-hero">
                    <h3 class="heading">
                        <span class="kv-hero-title">
                            <i class="fa fa-usd"></i>
                            <span>Weekly Sales Reports</span>
                        </span>

                        <a class="v-btn v-btn-primary pull-right"
                           href="{{ url('/salesection/create') }}">
                            <i class="fa fa-plus"></i> New Week Report
                        </a>
                    </h3>
                </div>
            </div>
        </div>

        @if(Session::has('message'))
            <div class="alert alert-success">
                {{ Session::get('message') }}
            </div>
        @endif

        @if($errors->hasAny(['date', 'search', 'from', 'to']))
            <div class="alert alert-danger" role="alert">{{ $errors->first('date') ?: $errors->first('search') ?: $errors->first('from') ?: $errors->first('to') }}</div>
        @endif

        <div class="row">
            <div class="col-sm-12">
                <div class="widget">
					<div class="row kv-sales-toolbar">
                        <form class="kv-sales-filters" id="sales-report-filters" method="GET" action="{{ route('salesection.filter.data') }}">
							<label class="sr-only" for="report_date_range">Select a reporting week</label>
							<input
								type="text"
								title="Select the reporting week"
								name="week_range"
								id="report_date_range"
								class="form-control"
								value="{{ !empty($selectedWeek) ? date('m-d-Y', strtotime($selectedWeek['start_date'])).' - '.date('m-d-Y', strtotime($selectedWeek['end_date'])) : '' }}"
								placeholder="Select week"
								autocomplete="off"
							/>

							<input
								type="search"
								name="search"
								id="search"
								class="form-control"
								placeholder="WEEK #"
                                aria-label="Store week number"
                                value="{{ empty($selected_date) ? request('search', '') : '' }}"
							/>

							<button type="submit" id="searchButton">FILTER</button>
						</form>

					</div>
                    <div class="widget-content">
                        <div class="responsive-table">

                            <table id="example"
                                   class="table table-bordered"
                                   cellspacing="0"
                                   width="100%">

                                <thead>
                                    <tr>
                                        <th>CALENDAR WEEK</th>
                                        <th>WEEK #</th>
                                        <th>START DATE</th>
                                        <th>END DATE</th>
                                        <th>Gross Sales</th>
                                        <th>Net Sales</th>
                                        <th>Labor %</th>
                                        <th>EZ Drop Signups</th>
                                        <th>New Customers</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($data as $dat)

                                        @php
                                            $week = getWeekByDate($dat->dataDate);

                                            $weekdate = getStartAndEndDatebyweek(
                                                $week,
                                                date('Y-m-d', strtotime($dat->dataDate))
                                            );

                                            $tot_sale = getLaberRate(
                                                $dat->location_id,
                                                $dat->storeNo
                                            );

                                            $range = $dat->storeNo;

                                            $gsale = number_format($dat->amount, 2);

                                            $sale_tax = getSaleTax(
                                                $dat->location_id,
                                                $weekdate['start_date'],
                                                $weekdate['end_date']
                                            );

                                            $netsale = getNetSale(
                                                $dat->location_id,
                                                $weekdate['start_date'],
                                                $weekdate['end_date']
                                            ) - $sale_tax;
                                        @endphp

                                        <tr>
                                            <td>{{ $week }}</td>

                                            <td>{{ $dat->storeNo }}</td>

                                            <td>
                                                {{ date('m-d-Y', strtotime($weekdate['start_date'])) }}
                                            </td>

                                            <td>
                                                {{ date('m-d-Y', strtotime($weekdate['end_date'])) }}
                                            </td>

                                            <td>{{ $gsale }}</td>

                                            <td>{{ number_format($netsale, 2) }}</td>

                                            <td>
                                                @if($netsale > 0 && $tot_sale > 0)
                                                    {{ number_format(($tot_sale / $netsale) * 100, 2) }}
                                                @else
                                                    0.00
                                                @endif
                                            </td>

                                            <td>{{ $dat->ez_drop_signups ?? '—' }}</td>
                                            <td>{{ $dat->new_customers ?? '—' }}</td>
                                            <td>
                                                {{ link_to_route(
                                                    'salesection.edit',
                                                    '',
                                                    ['record-'.$dat->id],
                                                    [
                                                        'class' => 'fa fa-pencil',
                                                        'data-toggle' => 'tooltip',
                                                        'data-placement' => 'left',
                                                        'title' => 'Edit'
                                                    ]
                                                ) }}

                                                &nbsp;

                                                {{ link_to_route(
                                                    'salesection.printData',
                                                    '',
                                                    [$dat->storeNo],
                                                    [
                                                        'class' => 'fa fa-print',
                                                        'data-toggle' => 'tooltip',
                                                        'data-placement' => 'left',
                                                        'title' => 'Print'
                                                    ]
                                                ) }}

                                                &nbsp;

                                                {{ link_to_route(
                                                    'labor_report',
                                                    '',
                                                    [$range],
                                                    [
                                                        'class' => 'fa fa-file',
                                                        'data-toggle' => 'tooltip',
                                                        'data-placement' => 'left',
                                                        'title' => 'Labor Report'
                                                    ]
                                                ) }}
                                            </td>
                                        </tr>

                                    @endforeach
                                </tbody>

                            </table>
                            @include('salesections.sales-pagination', ['paginator' => $data])

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<script type="text/javascript">
$(function () {
    // The database now selects one page. Do not paginate that page again.
    $('#example').DataTable({aaSorting: [], paging: false, info: false, searching: false});
    $('#report_date_range').daterangepicker({
        autoUpdateInput: false,
        locale: { format: 'MM-DD-YYYY', separator: ' - ', cancelLabel: 'Clear' }
    });
    $('#report_date_range').on('apply.daterangepicker', function (event, picker) {
        $(this).val(picker.startDate.format('MM-DD-YYYY') + ' - ' + picker.endDate.format('MM-DD-YYYY'));
        $('#search').val('');
        this.form.requestSubmit();
    });
    $('#report_date_range').on('cancel.daterangepicker', function () { $(this).val(''); });
});
</script>

@endsection
