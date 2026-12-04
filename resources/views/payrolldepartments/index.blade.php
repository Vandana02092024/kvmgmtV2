@extends('layouts.layout')
@section('content')
<section id="dashboard-page" class="wrap">
    <div class="container-fluid">
        <div class="row">
			<div class="col-sm-12">
				<div class= "page-heading kv-page-hero">
					 <h3 class="heading">PAYROLL DEPARTMENTS
                        <a class="v-btn v-btn-primary pull-right"
                            style="margin-right:8px"
                            href="javascript:history.back();">
                            <i class="fa fa-arrow-left"></i>
                            BACK
                        </a>
                        <!-- <a class="v-btn v-btn-primary pull-right bg-light" href="{{ url('/menu') }}">BACK</a> -->
                        <!-- <a class="v-btn v-btn-primary pull-right" href="{{ url('/dashboard') }}">DASHBOARD</a> -->
                        <a class="v-btn v-btn-primary payroll-add-trigger pull-right" href="{{ url('/payrolldepartment/create') }}">NEW PAYROLL DEPARTMENT</a>
                    </h3>
				</div>
				<br />
			</div>
		</div>
        @include('shared.settings-record-status')
    @if(Session::has('message'))<div class="alert alert-success">{{ Session::get('message') }}</div>@endif
        <div class="row"><div class="col-sm-12 col-xs-12"><div class="widget"><div class="widget-content"><div class="responsive-table">
            <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%"><thead><tr><th>PAYROLL DEPARTMENT</th><th>ACTION</th></tr></thead><tbody>
                @foreach($payrolldepartments as $payrolldep)<tr><td>{{ $payrolldep->name }}</td><td>
                    {!! Form::open(array('route' => ['payrolldepartment.destroy', $payrolldep->id], 'method'=>'DELETE', 'class' => 'delete')) !!}
                    {{ link_to_route('payrolldepartment.edit','',[$payrolldep->id],['class' => 'fa fa-pencil','data-toggle'=>'tooltip','data-placement'=>'left','title'=>'Edit']) }} &nbsp;|&nbsp;
                    <!-- {{ link_to_route('payrolldepartment.archive', $payrolldep->status == 1 ? 'Archive' : 'Unarchive', ['id' => $payrolldep->id, 'st' => $payrolldep->status]) }} -->
                    {{ link_to_route(
                        'payrolldepartment.archive',
                        '',
                        ['id' => $payrolldep->id, 'st' => $payrolldep->status],
                        [
                            'class' => $payrolldep->status == '1' ? 'fa fa-archive' : 'fa fa-undo',
                            'data-toggle' => 'tooltip',
                            'data-placement' => 'top',
                            'title' => $payrolldep->status == '1' ? 'Archive' : 'Unarchive',
                        ]
                    ) }}
                    {!! Form::close() !!}
                </td></tr>@endforeach
            </tbody></table>
        </div></div></div></div></div>
    </div>
</section>
@php $payrollLabel = 'Payroll department'; $payrollRoute = 'payrolldepartment'; $payrollItems = $payrolldepartments; $payrollHasMultiplier = false; @endphp
@include('shared.payroll-category-department-modals')
<script>$(function(){ $('#example').DataTable({ordering:false}); });</script>
@endsection
