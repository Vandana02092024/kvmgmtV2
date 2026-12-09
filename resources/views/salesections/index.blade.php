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
        width: 205px;
        max-width: 100%;
        background: #fff;
        color: #18314f;
        cursor: pointer;
    }

    #ui-datepicker-div.kv-sales-week-calendar {
        box-sizing: border-box;
        width: min(320px, calc(100vw - 24px));
        padding: 10px;
        border: 1px solid #d4dfeb;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(14, 32, 55, .18);
        color: #18314f;
        font-family: inherit;
    }

    .kv-sales-week-calendar .ui-datepicker-header {
        padding: 5px 38px;
        border: 0;
        border-radius: 8px;
        background: #193d66;
        color: #fff;
    }

    .kv-sales-week-calendar .ui-datepicker-title {
        margin: 0;
        line-height: 30px;
    }

    .kv-sales-week-calendar .ui-datepicker-title span {
        font-size: var(--kv-text-body, 15px);
        font-weight: 700;
    }

    .kv-sales-week-calendar :is(.ui-datepicker-prev, .ui-datepicker-next) {
        top: 5px;
        display: grid;
        width: 30px;
        height: 30px;
        place-items: center;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #fff;
        cursor: pointer;
    }

    .kv-sales-week-calendar .ui-datepicker-prev { left: 5px; }
    .kv-sales-week-calendar .ui-datepicker-next { right: 5px; }
    .kv-sales-week-calendar :is(.ui-datepicker-prev, .ui-datepicker-next):hover { background: #31567e; }
    .kv-sales-week-calendar .ui-datepicker-header .ui-icon { display: none; }

    .kv-sales-week-calendar :is(.ui-datepicker-prev, .ui-datepicker-next)::before {
        width: 8px;
        height: 8px;
        border-right: 2px solid currentColor;
        border-bottom: 2px solid currentColor;
        content: '';
    }

    .kv-sales-week-calendar .ui-datepicker-prev::before { transform: rotate(135deg); }
    .kv-sales-week-calendar .ui-datepicker-next::before { transform: rotate(-45deg); }

    .kv-sales-week-calendar .ui-datepicker-calendar {
        table-layout: fixed;
        margin: 6px 0 0;
    }

    .kv-sales-week-calendar .ui-datepicker-calendar th { padding: 6px 0; }
    .kv-sales-week-calendar .ui-datepicker-calendar th span { color: #536980; font-size: var(--kv-text-caption, 12px); }
    .kv-sales-week-calendar .ui-datepicker-calendar td { padding: 2px; }

    .kv-sales-week-calendar .ui-datepicker-calendar td a {
        padding: 0;
        border: 1px solid transparent;
        border-radius: 6px;
        background: #f3f6fa;
        color: #18314f;
        font-size: var(--kv-text-body, 14px);
        line-height: 32px;
        text-align: center;
    }

    .kv-sales-week-calendar .ui-datepicker-calendar .ui-datepicker-today a { border-color: #6c92b8; }
    .kv-sales-week-calendar .ui-datepicker-calendar .kv-selected-week a { background: #193d66; color: #fff; }
    .kv-sales-week-calendar .ui-datepicker-calendar tbody tr:hover td a { background: #e2edf9; color: #18314f; }
    .kv-sales-week-calendar .ui-datepicker-calendar td a:hover,
    .kv-sales-week-calendar .ui-datepicker-calendar td a:focus-visible,
    .kv-sales-week-calendar .ui-datepicker-calendar .ui-datepicker-days-cell-over a { border-color: #193d66; }

    .kv-sales-filters #searchButton {
        min-height: 40px;
        padding: 7px 14px;
        border: 1px solid var(--kv-gold, #f4bc3b);
        border-radius: 6px;
        color: #17263b;
        background: var(--kv-gold, #f4bc3b);
        cursor: pointer;
        font-size: var(--kv-text-body, 13px);
        font-weight: 700;
        white-space: nowrap;
    }

    .kv-sales-filters #searchButton:hover,
    .kv-sales-filters #searchButton:focus { background: #ffd15e; }

    .kv-sales-filters .kv-sales-clear-filter {
        display: inline-flex;
        align-items: center;
        min-height: 40px;
        padding: 7px 14px;
        border: 1px solid #b9c9dc;
        border-radius: 6px;
        background: #fff;
        color: #193d66;
        font-size: var(--kv-text-body, 13px);
        font-weight: 700;
    }

    .kv-sales-filters .kv-sales-clear-filter:hover,
    .kv-sales-filters .kv-sales-clear-filter:focus { background: #eef4fb; }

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

        @if($errors->hasAny(['week_range', 'date', 'search', 'from', 'to']))
            <div class="alert alert-danger" role="alert">{{ $errors->first('week_range') ?: $errors->first('date') ?: $errors->first('search') ?: $errors->first('from') ?: $errors->first('to') }}</div>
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
                                readonly
							/>

							<button type="submit" id="searchButton">FILTER</button>
                            <a class="kv-sales-clear-filter" href="{{ route('salesection.index') }}" aria-label="Clear week filter">Clear</a>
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
    var dateFormat = 'mm-dd-yy';
    var selectedWeekStart;
    var selectedWeekEnd;
    $('#report_date_range').datepicker({
        dateFormat: dateFormat,
        firstDay: 6,
        showAnim: '',
        beforeShow: function (input, calendar) {
            var range = input.value.split(' - ');
            selectedWeekStart = range[0] ? $.datepicker.parseDate(dateFormat, range[0]) : null;
            selectedWeekEnd = range[1] ? $.datepicker.parseDate(dateFormat, range[1]) : null;
            calendar.dpDiv.addClass('kv-sales-week-calendar');
            return { defaultDate: selectedWeekStart };
        },
        beforeShowDay: function (date) {
            var isSelected = selectedWeekStart && selectedWeekEnd && date >= selectedWeekStart && date <= selectedWeekEnd;
            return [true, isSelected ? 'kv-selected-week' : ''];
        },
        onClose: function (dateText, calendar) {
            calendar.dpDiv.removeClass('kv-sales-week-calendar');
        },
        onSelect: function (dateText) {
            var start = $.datepicker.parseDate(dateFormat, dateText);
            start.setDate(start.getDate() - (start.getDay() + 1) % 7);
            var end = new Date(start);
            end.setDate(end.getDate() + 6);
            this.value = $.datepicker.formatDate(dateFormat, start) + ' - ' + $.datepicker.formatDate(dateFormat, end);
        }
    }).on('click', function () {
        $(this).datepicker('show');
    });
});
</script>

@endsection
