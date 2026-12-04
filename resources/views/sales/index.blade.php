@extends('layouts.layout')

@section('content')
@php $settingsItemType = 'sale'; $settingsItemLabel = 'Sale'; $settingsItems = $sales; @endphp
<section id="dashboard-page" class="wrap">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class= "page-heading kv-page-hero">
					<h3 class="heading">SALE
					<!-- <a class="v-btn v-btn-primary pull-right bg-light" href="{{ url('/menu') }}">
						<i class="fa fa-arrow-left " style="margin-right: 5px"> </i>
						BACK
					</a> -->
					<a class="v-btn v-btn-primary pull-right"
						style="margin-right:8px"
						href="javascript:history.back();">
						<i class="fa fa-arrow-left"></i>
						BACK
						</a>
					<!-- <a class="v-btn v-btn-primary pull-right" href="{{ url('/dashboard') }}">DASHBOARD</a> -->
                    <a class="v-btn v-btn-primary pull-right" href="#addSettingsItemModal" data-toggle="modal">NEW SALE</a>
					</h3>
				</div>
				<br />
			</div>
		</div>

		@include('shared.settings-record-status')
    @if(Session::has('message'))
            <div class="alert alert-success">
                {{ Session::get('message') }}
            </div>
        @endif

        
		<div class="row">
			<div class="col-sm-12 col-xs-12">
				<div class="widget">
					<div class="widget-content">
							<div class="responsive-table">
								<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
							        <thead>
							            <tr>
							                <th>NAME</th>
							                							                
							                <th>ACTION</th>
							            </tr>
							        </thead>
							        <tbody>
							            @foreach($sales as $sale)
			                            <tr>
			                                <td>{{ $sale->name }}</td>
			                                                               
			                                <td>
			                                    {!! Form::open(array('route' => ['sale.destroy', $sale->id], 'method'=>'DELETE', 'class' => 'delete')) !!}
			                                        
													<a href="#editSettingsItemModal{{ $sale->id }}" class="fa fa-pencil" data-toggle="modal" data-placement="left" title="edit"></a>
													
													|

													{{ link_to_route(
														'sale.archive',
														'',
														['id' => $sale->id, 'st' => $sale->status],
														[
															'class' => $sale->status == '1' ? 'fa fa-archive' : 'fa fa-undo',
															'data-toggle' => 'tooltip',
															'data-placement' => 'top',
															'title' => $sale->status == '1' ? 'Archive' : 'Unarchive',
														]
													) }}
													
													<!-- {{ link_to_route('sale.archive', $sale->status == 1 ? 'Archive' : 'Unarchive', ['id' => $sale->id, 'st' => $sale->status]) }} -->
			                                        <!-- |
			                                        {{ Form::button('',['class'=>'fa fa-close','type'=>'submit','data-toggle'=>"tooltip", 'data-placement'=>"right", 'title'=>"delete"]) }} -->

			                                    {!! Form::close() !!}
			                                     
			                                </td>
			                            </tr>
			                            @endforeach
							        </tbody>
							    </table>
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	@include('shared.location-settings-modals')
</section>

<script type="text/javascript">
	$(document).ready(function() {
	    $('#example').DataTable({
  "ordering": false
});
	} );

	$(".delete").on("submit", function(){
        return confirm("Do you want to delete this user?");
    });
</script>
@endsection
