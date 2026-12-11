@extends('layouts.layout')

@section('content')
 <!-- <link media="all" type="text/css" rel="stylesheet" href="https://kvmgmt.com/plugins/datatable/dataTables.bootstrap.min.css"> -->
<!-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs jqueryui/1.12.1/jquery-ui.css"> -->
<!-- <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script> -->
<script type="text/javascript" src="{{ asset('js/bootstrap-multiselect.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/bootstrap-multiselect.css') }}" type="text/css">
<style>
  html, body {

  height: 100%;
  margin: 0px;
}
.amcharts-chart-div a {
    display: none!important;
    }
 td.details-control {
    background: url('img/details_open.png') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control {
    background: url('img/details_close.png') no-repeat center center;
}


.cur_data th{
	font-size:var(--kv-text-body, 14px);
}
.cur_td {
    font-size: var(--kv-text-body, 14px);
}
table.dataTable thead .sorting_asc, .sorting_desc, .sorting {
    background-image: none !important;
}
/*.sw-20{
	width: 20%;
}*/

 </style>

<section id="dashboard-page" class="wrap kv-report-page">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="page-heading kv-page-hero kv-reports-hero">
					<h3 class="heading">
						<span class="kv-hero-title"><i class="fa fa-bar-chart"></i><span>Reports &amp; Analytics</span></span>
						<span class="kv-report-actions">
							<a class="v-btn v-btn-primary kv-report-primary-action" id="print_data" href="#" aria-disabled="true">Print / PDF</a>
							<!-- <a class="v-btn v-btn-primary kv-report-secondary-action" href="{{ url('/dashboard') }}">MENU</a> -->
						</span>
					</h3>
			</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12 top-filter">
				<div class="widget">
					<div class="widget-content">
						<form id="report-filters" data-base-url="{{ url('/') }}" novalidate>
							@csrf
						<ul class="inline filter-list">
							<li class="filter-item">
								<label for="weeklyDatePicker">Start Date</label>
								<input type="text" class="form-control filter-sm" value="{{ $reportStart }}" autocomplete="off" id="weeklyDatePicker" placeholder="MM-DD-YYYY">
							</li>
							<li class="filter-item">
								<label for="weeklyDatePicker1">End Date</label>
								<input type="text" class="form-control filter-sm" value="{{ $reportEnd }}" autocomplete="off" id="weeklyDatePicker1" placeholder="MM-DD-YYYY">
							</li>
							<li class="filter-item">
								<label for="sort-by">Sort By</label>
								<select class="form-control filter-sm" id="sort-by">
									<option value="">Select</option>
									<?php
									$selected = '';
									foreach($sorting as $k=>$v){
									?>
									<option value="<?php echo $k; ?>" <?php if($k == 2) echo 'selected';?>><?php echo $v; ?></option>

									<?php } ?>
								</select>
							</li>
							<li class="filter-item">
								<label for="loc">Location</label>
								<select class="form-control multi-dropdown filter-sm" id="loc" multiple="multiple">
									<!-- <option value=''>Select Location</option> -->
									<?php
									// $selected = '';
									foreach($location as $k=>$v){ ?>
									<option value="<?php echo $k; ?>"
										<?php if($k == $locationId)echo 'selected'; ?> >
										<?php echo $v; ?></option>

									<?php } ?>
								</select>
							</li>
							<li class="filter-item">
								<label for="sales">Sales</label>
								<select class="form-control multi-dropdown" id="sales" multiple="multiple">
									<!-- <option value=''>Select Sales</option> -->
									<?php foreach($sales as $k=>$v){ ?>
									<option value="<?php echo $k; ?>" selected><?php echo $v; ?></option>

									<?php } ?>
								</select>
							</li>
							<li class="filter-item">
								<label for="discount">Discounts</label>
								<select class="form-control multi-dropdown" id="discount" multiple="multiple">
								<!-- 	<option value=''>Select Discounts</option> -->
									<?php foreach($discount as $k=>$v){ ?>
									<option value="<?php echo $k; ?>" selected ><?php echo $v; ?></option>

									<?php } ?>
								</select>
							</li>
							<li class="filter-item">
								<label for="adjustment">Adjustments</label>
								<select class="form-control multi-dropdown" id="adjustment" multiple="multiple">
									<!-- <option value=''>Select Adjustment</option> -->
									<?php foreach($adjustment as $k=>$v){ ?>
									<option value="<?php echo $k; ?>" selected ><?php echo $v; ?></option>

									<?php } ?>
								</select>
							</li>
							<li class="filter-item">
								<label for="receipt">Receipts</label>
								<select class="form-control multi-dropdown" id="receipt" multiple="multiple">
									<!-- <option value=''>Select Receipt</option> -->
									<?php foreach($receipt as $k=>$v){ ?>
									<option value="<?php echo $k; ?>" selected ><?php echo $v; ?></option>

									<?php } ?>
								</select>
							</li>
							<li class="filter-item">
								<label for="sort-by1">Data By</label>
								<select class="form-control filter-sm" id="sort-by1">
									<option value="">Select</option>
									<?php
									$selected = '';
									foreach($sorting1 as $k=>$v){
									?>
									<option value="<?php echo $k; ?>" <?php if($k == 0) echo 'selected';?>><?php echo $v; ?></option>

									<?php } ?>
								</select>
							</li>
							<!-- <li class="filter-item">
								<label for="sort-by1">Data By</label>
								  <div class="radio" id="sort-by1">
									<?php
									$checked = '';
									foreach($sorting1 as $k=>$v){ ?>
									<label><input type="radio" value="<?php echo $k; ?>" name="optradio" <?php if($k == 0) echo 'checked';?>><?php echo $v; ?></label>
									<?php } ?>
								</div>
							</li> -->
						</ul>
						<div class="kv-report-filter-actions">
							<p id="report-status" role="status" aria-live="polite"></p>
							<button type="submit" id="submit_alert" class="kv-report-submit">Apply filters</button>
						</div>
						</form>

					</div>
				</div>
			</div>
		</div>
<style type="text/css">
	.stats{    padding: 10px;
    background-color: #fff;
    margin-bottom: 10px;
    box-shadow: 0 1px 3px #ddd;
}
.stats-row{font-size: var(--kv-text-body, 16px);
    margin-bottom: 10px;
    font-weight: 700;}
	.stats h4{font-size: var(--kv-text-body, 16px);
    color: #9a9a9a;
    margin-bottom: 15px;}
	.stats p{    font-size: var(--kv-text-body, 13px);
    color: #272727;}
	/* Keep menus above report results, with no clipping by the filter card. */
	.top-filter { position: relative; z-index: 30; }
	.top-filter .widget, .top-filter .widget-content { overflow: visible !important; }
	.top-filter .filter-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 145px), 1fr)); align-items: end; gap: 10px 12px; padding: 0; margin: 0; }
	.top-filter .filter-list > .filter-item { min-width: 0; padding: 0; margin: 0; border: 0; }
	.top-filter .filter-item > label { display: block; margin-bottom: 4px; }
	.top-filter .filter-item > .form-control,
	.top-filter .multiselect-native-select,
	.top-filter .multiselect-native-select .btn-group { display: block; width: 100%; min-width: 0; }
	.top-filter .filter-item > .form-control,
	.top-filter button.multiselect { min-height: 38px; border: 1px solid #aebfd3; border-radius: 6px; color: #18314f; background: #fff; box-shadow: none; font-size: var(--kv-text-body, 14px); }
	.top-filter button.multiselect { display: flex; float: none; align-items: center; justify-content: space-between; gap: 8px; text-align: left; }
	.top-filter button.multiselect:hover, .top-filter .open > button.multiselect { border-color: #5279a5; color: #18314f; background: #f0f5fb; }
	.top-filter .multiselect-selected-text { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
	.top-filter button.multiselect .caret { flex: 0 0 auto; }
	.top-filter .multiselect-container { z-index: 40; right: 0; left: 0; min-width: 0; width: 100%; margin-top: 4px; padding: 4px; overflow-x: hidden; overflow-y: auto; border: 1px solid #aebfd3; border-radius: 6px; background: #fff; box-shadow: 0 8px 22px rgba(14,32,55,.18); }
	.top-filter .multiselect-container > li > a { padding: 0; border-radius: 4px; color: #18314f; background: #fff; white-space: normal; }
	.top-filter .multiselect-container > li > a > label.checkbox { display: flex; align-items: flex-start; gap: 7px; height: auto; padding: 7px 6px !important; color: inherit; font-size: var(--kv-text-body, 14px); line-height: 1.4; overflow-wrap: anywhere; }
	.top-filter .multiselect-container > li > a > label > input[type=checkbox] { position: static; flex: 0 0 auto; margin: 2px 0 0; accent-color: #17467c; }
	.top-filter .multiselect-container > li > a:hover,
	.top-filter .multiselect-container > li > a:focus { color: #18314f; background: #edf3fa; }
	.top-filter .multiselect-container > li.active > a,
	.top-filter .multiselect-container > li.kv-report-option-selected > a,
	.top-filter .multiselect-container > li.multiselect-all > a:has(input:checked) { color: #153b68; background: #dcecff; font-weight: 700; }
	.top-filter .multiselect-container > li.kv-report-option-selected > a > label.checkbox { font-weight: inherit; }
	.top-filter .multiselect-container > li > a:focus-visible,
	.top-filter button.multiselect:focus-visible { outline: 2px solid #2863a5; outline-offset: -2px; }
	.top-filter .multiselect-filter { position: sticky; top: -4px; z-index: 1; padding: 3px 0 5px; background: #fff; }
	.top-filter .multiselect-filter .input-group { display: flex; align-items: stretch; width: 100%; margin: 0; }
	.top-filter .multiselect-filter .input-group-addon,
	.top-filter .multiselect-filter .input-group-btn { display: flex; flex: 0 0 auto; width: auto; align-items: center; }
	.top-filter .multiselect-filter .input-group-addon,
	.top-filter .multiselect-filter .multiselect-clear-filter { padding: 5px 6px; }
	.top-filter .multiselect-filter .multiselect-search { flex: 1 1 0; width: 0; min-width: 0; padding: 5px 6px; color: #18314f; }
	.kv-report-filter-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 10px 16px; margin-top: 14px; padding-top: 12px; border-top: 1px solid #e3eaf2; }
	#report-status { flex: 1 1 180px; margin: 0; font-size: var(--kv-text-body, 14px); color: #425c79; }
	#report-status[data-state="error"] { color: #9d2525; }
	#print_data[aria-disabled="true"] { opacity: .65; cursor: not-allowed; }
	.kv-report-submit { min-height: 38px; padding: 8px 18px; border: 1px solid #193d66; border-radius: 6px; background: #193d66; color: #fff; font-size: var(--kv-text-body, 14px); font-weight: 700; }
	.kv-report-submit:hover { background: #24537f; }
	.kv-report-submit:disabled { opacity: .7; cursor: wait; }
	.kv-report-submit:focus-visible, .kv-report-detail-toggle:focus-visible { outline: 2px solid #2863a5; outline-offset: 2px; }
	.kv-report-page .widget-header h4 { margin: 0; color: #183653; font-size: calc((17px + var(--kv-text-growth, 0px)) * var(--app-font-scale, 1)); }
	.kv-report-period-summary { margin-bottom: 14px; }
	.kv-report-summary-heading { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px 12px; margin-bottom: 10px; }
	.kv-report-summary-heading .stats-row { margin: 0; }
	.kv-report-flow-link { display: inline-flex; align-items: center; gap: 6px; font-size: var(--kv-text-body, 16px); }
	.kv-report-overview-row {
		--report-card-height: clamp(420px, 66vh, 620px);
		display: flex;
		flex-wrap: wrap;
	}
	.kv-report-overview-row > .col-md-6 {
		display: flex;
		min-width: 0;
	}
	.kv-report-overview-row::before,
	.kv-report-overview-row::after { display: none; }
	.kv-report-overview-card {
		display: flex;
		flex-direction: column;
		width: 100%;
		height: var(--report-card-height);
		min-width: 0;
	}
	.kv-report-overview-card > .widget-content {
		display: flex;
		flex: 1 1 auto;
		flex-direction: column;
		min-height: 0;
		min-width: 0;
	}
	.kv-report-overview-card #chartdiv,
	.kv-report-overview-card #report_data { flex: 1 1 0; min-height: 0; min-width: 0; }
	.kv-report-overview-card #chartdiv { width: 100%; }
	.kv-report-overview-card #report_data { overflow: auto; }
	@media (max-width: 991px) {
		.kv-report-overview-row > .col-md-6 { width: 100%; }
	}
	.kv-report-table-scroll, .kv-report-page #report_data { overflow-x: auto; }
	.kv-report-page #current_date { min-width: 405px; margin: 0; }
	.kv-report-table td, .kv-report-table th, .kv-report-detail-table td, .kv-report-detail-table th { white-space: nowrap; }
	.kv-report-detail-toggle { min-width: 26px; min-height: 26px; border: 1px solid #aebfd3; border-radius: 5px; background: #edf3fa; color: #183653; font-weight: 700; }
	.kv-report-empty { padding: 24px 16px; color: #425c79; font-size: var(--kv-text-body, 15px); }
	#myModal.kv-report-flow-modal { z-index: 1300; }
	.ui-datepicker { z-index: 1201 !important; }
	#chartdiv-pre {width: 100%; height: 300px;}
	#chartdiv-month {width: 100%;height: 300px;}
	#linechart-test1,
	#linechart-test2 {width: 100%; height: 340px;}
	.chart-icon .fa-line-chart:before {background-color: transparent;}
</style>

		<section class="kv-report-period-summary" aria-label="Weekly and monthly totals">
			<div class="row">
				<div class="col-xs-12 kv-report-summary-heading">
					<h4 class="stats-row">Last Week - Total Amount</h4>
					<a href="#myModal" class="kv-report-flow-link chart-icon" aria-label="View weekly and monthly flow charts" data-toggle="modal" data-target="#myModal">
						Flow Chart <i class="fa fa-line-chart" aria-hidden="true"></i>
					</a>
				</div>
			</div>
			<div class="row">
				@foreach($preWeek as $key3=>$val3)
				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Sales</h4>
						<p>${{$val3->sale_sales}}</p>
					</div>
				</div>

				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Discounts</h4>
						<p>${{$val3->dis_sales}}</p>
					</div>
				</div>
				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Adjustment</h4>
						<p>${{$val3->adj_sales}}</p>
					</div>
				</div>
				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Receipts</h4>
						<p>${{$val3->rec_sales}}</p>
					</div>
				</div>
					@endforeach
			</div>
			<div class="row">
				<div class="col-md-12">
					<h4 class="stats-row">Last Month - Total Amount</h4>
				</div>
			</div>
			<div class="row">
				@foreach($preMonth as $key4=>$val4)
				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Sales</h4>
						<p>${{$val4->sale_sales}}</p>
					</div>
				</div>
				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Discounts</h4>
						<p>${{$val4->dis_sales}}</p>
					</div>
				</div>
				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Adjustment</h4>
						<p>${{$val4->adj_sales}}</p>
					</div>
				</div>
				<div class="col-xs-6 col-sm-3">
					<div class="stats">
						<h4>Receipts</h4>
						<p>${{$val4->rec_sales}}</p>
					</div>
				</div>
				@endforeach
			</div>
			<div class="modal fade kv-report-flow-modal" id="myModal" role="dialog" aria-labelledby="report-flow-title">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title" id="report-flow-title">Monthly and weekly flow charts</h4>
							<span style="font-size: var(--kv-text-body, 16px);">{{ $locationName }}</span>
						</div>
						<div class="modal-body">
							<div class="container-fluid">
								<div class="row">
									<div class="col-md-6">
										<h4>Last Week - Total Amount</h4>
										<div id="chartdiv-pre" style="width: 100%"></div>
									</div>
									<div class="col-md-6">
										<h4>Last Month - Total Amount</h4>
										<div id="chartdiv-month"  style="width: 100%"></div>
									</div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
			</div>
		</section>

		<div class="row kv-report-overview-row">
			<div class="col-md-6">
				<div class="widget kv-report-overview-card">
					<div class="widget-header">
						<h4 id="report-overview-title">Amounts by category and location</h4>
					</div>
					<div class="widget-content"  style=" padding: 0;">
						<div id="chartdiv"></div>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="widget kv-report-overview-card">
					<div class="widget-header"><h4 id="report-results-title">Report results</h4></div>
					<div class="widget-content">
						<p class="text-muted">Each row shows sales totals by location. Expand a row for the category breakdown.</p>
						<div class="responsive-table" id="report_data" tabindex="0" role="region" aria-labelledby="report-results-title"><p class="kv-report-empty">Select filters to view results.</p></div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6" id="report-sales-amounts">

				<div class="widget">
					<div class="widget-header">
						<h4>Sales amount by location</h4>
					</div>
					<div class="widget-content">
						<div id="linechart-test1">	</div>
					</div>
				</div>




			</div>

			<div class="col-md-6" id="report-sales-units">
				<div class="widget">
					<div class="widget-header">
				<h4>Sales units by location</h4>
				</div>
				<div class="widget-content">
						<div id="linechart-test2"></div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-12 col-md-6">
				<div class="widget">
					<div class="widget-header" style="padding-bottom: 10px;">
						<h4 id="current-reporting-title">Current Reporting Data - <span style="font-size: var(--kv-text-body, 16px);">{{ $locationName }}</span>
						</h4>
					</div>
					<div class="widget-content"  style=" padding: 0;">
						<div class="kv-report-table-scroll" tabindex="0" role="region" aria-labelledby="current-reporting-title">
							<table id="current_date" class="table display nowrap" style="width:100%; border: 1px solid #fff;">

								@foreach($currentData as $key=>$val)
								@foreach($currentMonth as $key1=>$val1)
								@foreach($currentYear as $key2=>$val2)
								@foreach($preYear as $key3=>$val3)
								<tr style="background: #ddd" class="cur_data">
									<th></th>
									<th>Today<br>(<?php echo date("m/d/Y") ?>)</th>
									<th>Current<br>Month<br>(<?php echo date("m/Y") ?>)</th>
									<th>Current<br>Year<br>(<?php echo date("Y") ?>)</th>
									<th>Previous<br>Year<br>(<?php echo date("Y",strtotime("-1 year")) ?>)</th>
								</tr>
								<tr>
									<td class="cur_td"><b>Sale</b></td>
									<td>${{$val->sale_sales}}</td>
									<td>${{$val1->sale_sales}}</td>
									<td>${{$val2->sale_sales}}</td>
									<td>${{$val3->sale_sales}}</td>
								</tr>
								<tr>
									<td class="cur_td"><b>Discount</b></td>
									<td>${{$val->dis_sales}}</td>
									<td>${{$val1->dis_sales}}</td>
									<td>${{$val2->dis_sales}}</td>
									<td>${{$val3->dis_sales}}</td>
								</tr>
								<tr>
									<td class="cur_td"><b>Adjustment</b></td>
									<td>${{$val->adj_sales}}</td>
									<td>${{$val1->adj_sales}}</td>
									<td>${{$val2->adj_sales}}</td>
									<td>${{$val3->adj_sales}}</td>
								</tr>

								<tr>
									<td class="cur_td"><b>Receipts</b></td>
									<td>${{$val->rec_sales}}</td>
									<td>${{$val1->rec_sales}}</td>
									<td>${{$val2->rec_sales}}</td>
									<td>${{$val3->rec_sales}}</td>
								</tr>
								@endforeach
								@endforeach
								@endforeach
								@endforeach
							</table>
						</div>
					</div>
					<div class="widget-footer">
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script src="{{ asset('plugins/amchart/amcharts.js') }}"></script>
<script src="{{ asset('plugins/amchart/serial.js') }}"></script>
<script src="{{ asset('plugins/amchart/light.js') }}"></script>
<script type="text/javascript">
$(function () {
    // Initialize the multi-select dropdown independently from optional datepicker
    // plugins so a missing datepicker CDN cannot leave native list boxes visible.
    if ($.fn.multiselect) {
        $('.top-filter .multi-dropdown').multiselect({
            includeSelectAllOption: true,
            selectAllText: ' Select All',
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 300,
            selectedClass: 'kv-report-option-selected',
            buttonWidth: '100%',
            numberDisplayed: 1,
            nonSelectedText: 'Choose options',
            nSelectedText: 'selected',
            allSelectedText: 'All selected'
        });
    }
    if ($.fn.datepicker) {
        $('#weeklyDatePicker, #weeklyDatePicker1').datepicker({ dateFormat: 'mm-dd-yy' });
    }
});
$(function () {
    var modal = $('#myModal').appendTo(document.body);
    var flowCharts;
    modal.on('shown.bs.modal', function () {
        if (!window.AmCharts) {
            $('#chartdiv-pre, #chartdiv-month').text('Charts could not load. Refresh the page to retry.');
            return;
        }
        if (flowCharts) {
            flowCharts.forEach(function (chart) { chart.invalidateSize(); });
            return;
        }
var weeklyChart = AmCharts.makeChart("chartdiv-pre", {
    "fontSize": 14,
	"type": "serial",
     "theme": "light",
	"categoryField": "dept",
	"rotate": true,
	"startDuration": 1,
	"categoryAxis": {
		"gridPosition": "start",
		"position": "left"
	},
	"trendLines": [],
	"graphs": [
		{
			"balloonText": "Amount:[[value]]",
			"fillAlphas": 0.8,
			"id": "AmGraph-1",
			"lineAlpha": 0.2,
			"title": "Amount",
			"type": "column",
			"valueField": "amount"
		}
	],
	"guides": [],
	"valueAxes": [
		{
			"id": "ValueAxis-1",
			"position": "top",
			"axisAlpha": 0,
			 "unitPosition": "left",
			      "unit": "$"
		}
	],
	"allLabels": [],
	"balloon": {},
	"titles": [],
	"dataProvider": [
		{
			"dept": 'Sale',
			"amount": "{{str_replace(',','',$val3->sale_sales)}}"

		},
		{
			"dept": 'Discounts',
			"amount": "{{str_replace(',','',$val3->dis_sales)}}"
		},
		{
			"dept": 'Adjustment',
			"amount": "{{str_replace(',','',$val3->adj_sales)}}"
		},
		{
			"dept": 'Receipts',
			"amount": "{{str_replace(',','',$val3->rec_sales)}}"
		}
	],
    "export": {
    	"enabled": true
     }

});
var monthlyChart = AmCharts.makeChart("chartdiv-month", {
    "fontSize": 14,
	"type": "serial",
     "theme": "light",
	"categoryField": "dept",
	"rotate": true,
	"startDuration": 1,
	"categoryAxis": {
		"gridPosition": "start",
		"position": "left"
	},
	"trendLines": [],
	"graphs": [
		{
			"balloonText": "Amount:[[value]]",
			"fillAlphas": 0.8,
			"id": "AmGraph-1",
			"lineAlpha": 0.2,
			"title": "Amount",
			"type": "column",
			"valueField": "amount"
		}
	],
	"guides": [],
	"valueAxes": [
		{
			"id": "ValueAxis-1",
			"position": "top",
			"axisAlpha": 0,
			 "unitPosition": "left",
			      "unit": "$"
		}
	],
	"allLabels": [],
	"balloon": {},
	"titles": [],
	"dataProvider": [
		{
			"dept": 'Sale',
			"amount": "{{str_replace(',','',$val4->sale_sales)}}"

		},

		{
			"dept": 'Discounts',
			"amount": "{{str_replace(',','',$val4->dis_sales)}}"
		},
		{
			"dept": 'Adjustment',
			"amount": "{{str_replace(',','',$val4->adj_sales)}}"
		},
		{
			"dept": 'Receipts',
			"amount": "{{str_replace(',','',$val4->rec_sales)}}"
		}
	],
    "export": {
    	"enabled": true
     }
});

        flowCharts = [weeklyChart, monthlyChart];
    });
});
function chart(graphdata,graphs,sign) {
    return AmCharts.makeChart("chartdiv", {
    "fontSize": 12,
		"legend": {
	    "useGraphSettings": true,
	    "position": "top",
        "fontSize": 11,
        "markerSize": 10,
        "horizontalGap": 10,
        "equalWidths": false
		  },
		  "type": "serial",
		     "theme": "light",
		  "categoryField": "department",
		  "rotate": false,
		  "startDuration": 1,
		  "categoryAxis": {
		    "gridPosition": "start",
		    "position": "left"
		  },
		  "trendLines": [],
		  "graphs":graphs,
		  "guides": [],
		  "valueAxes": [
		    {
		      "id": "ValueAxis-1",
		      "position": "top",
		      "axisAlpha": 0,
			   "unitPosition": "left",
			      "unit": sign
		    }
		  ],
		  "allLabels": [],
		  "balloon": {},
		  "titles": [],
		  "dataProvider": graphdata,
		    "export": {
		      "enabled": true
		     }
		});
}
function chartline(result1,graphline1) {
    return AmCharts.makeChart("linechart-test1", {
    "fontSize": 14,
        "type": "serial",
        "theme": "light",
        "pathToImages": "{{ asset('plugins/amchart/images') }}/",
        "dataDateFormat": "YYYY-MM-DD",
        "valueAxes": [{
            "id":"v1",
            "axisAlpha": 0,
            "position": "left",
			      "unitPosition": "left",
			      "unit": "$"
        }],
        "graphs": graphline1,

        "chartCursor": {
            "cursorPosition": "mouse",
            "pan": true,
             "valueLineEnabled":true,
             "valueLineBalloonEnabled":true
        },
        "categoryField": "sortBy",
        "categoryAxis": {
            "parseDates": false,
            "dashLength": 1,
            "minorGridEnabled": true,
            "position": "bottom"
        },
        exportConfig:{
          menuRight: '20px',
          menuBottom: '50px',
          menuItems: [{
          icon: '{{ asset('plugins/amchart/images') }}/export.png',
          format: 'png'
          }]
        },
        "dataProvider": result1
    }
);
}

function chartUnit(result2,graphUnit2) {
    return AmCharts.makeChart("linechart-test2", {
    "fontSize": 14,
        "type": "serial",
        "theme": "light",
        "legend": {"position": "top"},
        "pathToImages": "{{ asset('plugins/amchart/images') }}/",
        // "dataDateFormat": "YYYY-MM-DD",
        "valueAxes": [{
            "id":"v1",
            "axisAlpha": 0,
            "position": "left",
			       "unitPosition": "right",
			      "unit": " Unit"
        }],
        "graphs": graphUnit2,

        "chartCursor": {
            "cursorPosition": "mouse",
            "pan": true,
             "valueLineEnabled":true,
             "valueLineBalloonEnabled":true
        },
        "categoryField": "name",
        "categoryAxis": {
            "parseDates": false,
            "dashLength": 1,
            "minorGridEnabled": true,
            "labelRotation": 60,
            "fontSize": 13,
            "minHorizontalGap": 28,
            "position": "bottom"
        },
        exportConfig:{
          menuRight: '20px',
          menuBottom: '50px',
          menuItems: [{
          icon: '{{ asset('plugins/amchart/images') }}/export.png',
          format: 'png'
          }]
        },
        "dataProvider": result2
    }
);
}

// chartline.addListener("rendered", zoomChart);

// zoomChart();
// function zoomChart(){
//     //chart.zoomToIndexes(chart.dataProvider.length - 40, chart.dataProvider.length - 1);
//     chart.zoomToIndexes(0, 20);
// }
</script>
<script src="{{ asset('js/reporting-filters.js') }}?v={{ filemtime(base_path('js/reporting-filters.js')) }}"></script>
@endsection
