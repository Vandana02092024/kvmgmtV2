@extends('layouts.layout')

@section('content')
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<link rel="stylesheet" href="/resources/demos/style.css">

@include('reimbursements.claim-datepicker')
<style type="text/css">
	@media screen {
		#staffClaimForm .claim-items-card {
			max-height: 260px;
			height: 260px;
			display: flex;
			flex-direction: column;
			/* overflow-y: auto; */
			overflow-y: hidden;
		}

		#staffClaimForm .claim-items-card>.claim-card-body {
			flex: 1;
		}

		/* #staffClaimForm .claim-items-scroll table {
			width: 100%;
			min-width: 0;
			table-layout: fixed;
		} */

		#staffClaimForm .claim-items-scroll thead th {
			font-size: 0.75em;
			white-space: nowrap;
			overflow-wrap: anywhere;
		}

		/* #staffClaimForm .claim-items-scroll :is(th, td) {
			padding-inline: 3px;
		}

		#staffClaimForm .claim-items-scroll input.form-control {
			box-sizing: border-box;
			width: 100%;
			min-width: 0;
			max-width: 100%;
		} */

		#staffClaimForm .claim-items-scroll td:last-child ul {
			padding: 0;
			margin: 0;
		}
	}

	.office-use-section {
		padding: 10px 20px;
		background: #eee;
		margin: 10px;
	}

	#describe-garment-table>thead>tr>th {
		font-size: var(--kv-text-body, 14px);

	}

	textarea.form-control.animated {
		height: 30px;
	}

	.autoSize {
		display: inline-block;
		width: 600px;
		min-height: 34px;
		border: solid 1px #ccc;
	}

	.bigger_radio {
		width: 1.9em !important;
		height: 1.9em !important;
		margin-top: -2px !important;
		margin-left: -26px !important;
	}

	.bigger_radio_label {
		padding-left: 22px !important;
		padding-top: 10px !important;
	}
</style>
@include('reimbursements.claim-card-styles')


<section>
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="page-heading kv-page-hero kv-claims-hero">
					<h3 class="heading">
						<a class="v-btn v-btn-primary kv-claim-back" href="{{ url('/reimbursement') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> BACK</a>
						<span class="kv-claim-page-title">ZIPS REIMBURSEMENT FORM</span>
						<span class="kv-claim-header-actions">
							<a class="v-btn v-btn-primary kv-claim-menu" href="{{ url('/reimbursement') }}">MENU</a>
							<button type="button" class="v-btn v-btn-primary kv-claim-pdf" onclick="window.print()">PDF</button>
						</span>
					</h3>
				</div>
			</div>
		</div>
		<form id="staffClaimForm" class="kv-claim-card-form" method="POST" action="{{ route('reimbursement.store') }}">
			@csrf
			{!! Form::hidden('userRole', $userRole, ['class' => 'form-control ownerCheck']) !!}
			<input type="hidden" name="zip_type" value="0">
			<div class="row claim-equal-height">
				<!-- left side -->
				<div class="col-md-6 col-12 claim-column">
					<div class="claim-card">
						<div class="claim-card-heading">
							<h4>Claim and customer details</h4>
						</div>
						<div class="claim-card-body">
							<div class="kv-claim-details-grid">
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Today’s Date <span class="text-danger">*</span></label>
										<div>
											<input type="text" readonly value="{{ now()->format('m/d/Y') }}" name="today_date" class="form-control ">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Claim Check # <span class="text-danger">*</span></label>
										<div>
											<input type="text" name="claim_check" class="form-control">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Claim Check Date <span class="text-danger">*</span></label>
										<div>
											<input type="text" name="claim_check_date" class="form-control datepicker">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Special Claim Check # (if any)</label>
										<div>
											<input type="text" name="special_claim_check" class="form-control">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>First Name <span class="text-danger">*</span></label>
										<div>
											<input type="text" name="first_name" id="customer_name" class="form-control fetch_results">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Last Name <span class="text-danger">*</span></label>
										<div>
											<input type="text" name="last_name" id="customer_last_name" class="form-control fetch_results">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label for="staff-claim-email">Email Address <span class="text-danger">*</span></label>
										<div>
											<input type="email" id="staff-claim-email" name="email_address" class="form-control fetch_results" maxlength="50" autocomplete="email">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Telephone Number <span class="text-danger">*</span></label>
										<div>
											<input type="text" name="telephone_number" id="telephone_number" class="form-control fetch_results">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>City <span class="text-danger">*</span></label>
										<div>
											<input type="text" name="city" id="city" class="form-control fetch_results">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>State <span class="text-danger">*</span></label>
										<div>
											<select name="state" class="form-control fetch_results" id="state">
												<option value="">Select State</option>
												<option value="Alabama" @if( old('state')=='Alabama' ) selected="selected" ; @endif>Alabama</option>

												<option value="Alaska" @if( old('state')=='Alaska' ) selected="selected" ; @endif>Alaska</option>

												<option value="Arizona" @if( old('state')=='Arizona' ) selected="selected" ; @endif>Arizona</option>

												<option value="Arkansas" @if( old('state')=='Arkansas' ) selected="selected" ; @endif>Arkansas</option>

												<option value="California" @if( old('state')=='California' ) selected="selected" ; @endif>California</option>

												<option value="Colorado" @if( old('state')=='Colorado' ) selected="selected" ; @endif>Colorado</option>

												<option value="Connecticut" @if( old('state')=='Connecticut' ) selected="selected" ; @endif>Connecticut</option>

												<option value="Delaware" @if( old('state')=='Delaware' ) selected="selected" ; @endif>Delaware</option>

												<option value="District of Columbia" @if( old('state')=='District of Columbia' ) selected="selected" ; @endif>District of Columbia</option>

												<option value="Florida" @if( old('state')=='Florida' ) selected="selected" ; @endif>Florida</option>

												<option value="Georgia" @if( old('state')=='Georgia' ) selected="selected" ; @endif>Georgia</option>

												<option value="Hawaii" @if( old('state')=='Hawaii' ) selected="selected" ; @endif>Hawaii</option>

												<option value="Idaho" @if( old('state')=='Idaho' ) selected="selected" ; @endif>Idaho</option>

												<option value="Illinois" @if( old('state')=='Illinois' ) selected="selected" ; @endif>Illinois</option>

												<option value="Indiana" @if( old('state')=='Indiana' ) selected="selected" ; @endif>Indiana</option>

												<option value="Iowa" @if( old('state')=='Iowa' ) selected="selected" ; @endif>Iowa</option>

												<option value="Kansas" @if( old('state')=='Kansas' ) selected="selected" ; @endif>Kansas</option>

												<option value="Kentucky" @if( old('state')=='Kentucky' ) selected="selected" ; @endif>Kentucky</option>

												<option value="Louisiana" @if( old('state')=='Louisiana' ) selected="selected" ; @endif>Louisiana</option>

												<option value="Maine" @if( old('state')=='Maine' ) selected="selected" ; @endif>Maine</option>

												<option value="Maryland" @if( old('state')=='Maryland' ) selected="selected" ; @endif>Maryland</option>

												<option value="Massachusetts" @if( old('state')=='Massachusetts' ) selected="selected" ; @endif>Massachusetts</option>

												<option value="Michigan" @if( old('state')=='Michigan' ) selected="selected" ; @endif>Michigan</option>

												<option value="Minnesota" @if( old('state')=='Minnesota' ) selected="selected" ; @endif>Minnesota</option>

												<option value="Mississippi" @if( old('state')=='Mississippi' ) selected="selected" ; @endif>Mississippi</option>

												<option value="Missouri" @if( old('state')=='Missouri' ) selected="selected" ; @endif>Missouri</option>

												<option value="Montana" @if( old('state')=='Montana' ) selected="selected" ; @endif>Montana</option>

												<option value="Nebraska" @if( old('state')=='Nebraska' ) selected="selected" ; @endif>Nebraska</option>

												<option value="Nevada" @if( old('state')=='Nevada' ) selected="selected" ; @endif>Nevada</option>

												<option value="New Hampshire" @if( old('state')=='New Hampshire' ) selected="selected" ; @endif>New Hampshire</option>

												<option value="New Jersey" @if( old('state')=='New Jersey' ) selected="selected" ; @endif>New Jersey</option>

												<option value="New Mexico" @if( old('state')=='New Mexico' ) selected="selected" ; @endif>New Mexico</option>

												<option value="New York" @if( old('state')=='New York' ) selected="selected" ; @endif>New York</option>

												<option value="North Carolina" @if( old('state')=='North Carolina' ) selected="selected" ; @endif>North Carolina</option>

												<option value="North Dakota" @if( old('state')=='North Dakota' ) selected="selected" ; @endif>North Dakota</option>

												<option value="Ohio" @if( old('state')=='Ohio' ) selected="selected" ; @endif>Ohio</option>

												<option value="Oklahoma" @if( old('state')=='Oklahoma' ) selected="selected" ; @endif>Oklahoma</option>

												<option value="Oregon" @if( old('state')=='Oregon' ) selected="selected" ; @endif>Oregon</option>

												<option value="Pennsylvania" @if( old('state')=='Pennsylvania' ) selected="selected" ; @endif>Pennsylvania</option>

												<option value="Rhode Island" @if( old('state')=='Rhode Island' ) selected="selected" ; @endif>Rhode Island</option>

												<option value="South Carolina" @if( old('state')=='South Carolina' ) selected="selected" ; @endif>South Carolina</option>

												<option value="South Dakota" @if( old('state')=='South Dakota' ) selected="selected" ; @endif>South Dakota</option>

												<option value="Tennessee" @if( old('state')=='Tennessee' ) selected="selected" ; @endif>Tennessee</option>

												<option value="Texas" @if( old('state')=='Texas' ) selected="selected" ; @endif>Texas</option>

												<option value="Utah" @if( old('state')=='Utah' ) selected="selected" ; @endif>Utah</option>

												<option value="Vermont" @if( old('state')=='Vermont' ) selected="selected" ; @endif>Vermont</option>

												<option value="Virginia" @if( old('state')=='Virginia' ) selected="selected" ; @endif>Virginia</option>

												<option value="Washington" @if( old('state')=='Washington' ) selected="selected" ; @endif>Washington</option>

												<option value="West Virginia" @if( old('state')=='West Virginia' ) selected="selected" ; @endif>West Virginia</option>

												<option value="Wisconsin" @if( old('state')=='Wisconsin' ) selected="selected" ; @endif>Wisconsin</option>

												<option value="Wyoming" @if( old('state')=='Wyoming' ) selected="selected" ; @endif>Wyoming</option>

											</select>
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Zip Code <span class="text-danger">*</span></label>
										<div>
											<input type="text" id="zip" onKeyPress="if(this.value.length==5) return false;" name="zip_code" class="form-control numbersOnly fetch_results">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Do you have your original Claim check? </label>
										<div class="kv-claim-options">
											<label class="radio-inline">
												<input type="radio" id="cc1" value="1" name="original_claim_check">Yes
											</label>
											<label class="radio-inline">
												<input type="radio" id="cc2" value="0" name="original_claim_check">No
											</label>
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Item was? <span class="text-danger">*</span></label>
										<div class="kv-claim-options kv-claim-options-paired">
											<label class="radio-inline">
												<input type="radio" id="csp" value="1" name="item">Dry Cleaned
											</label>
											<label class="radio-inline">
												<input type="radio" id="csp" value="0" name="item">Laundered
											</label>
											<label class="radio-inline">
												<input type="radio" id="csp" value="2" name="item">Alterations
											</label>
											<label class="radio-inline">
												<input type="radio" id="csp" value="3" name="item">Household
											</label>
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Compensation</label>
										<div class="kv-claim-options kv-claim-options-paired">
											<label class="radio-inline">
												<input type="radio" id="csp" value="1" name="compensation">Store Credit
											</label>
											<label class="radio-inline">
												<input type="radio" id="csp" value="0" name="compensation">Check
											</label>
											<label class="radio-inline">
												<input type="radio" id="csp" value="2" name="compensation">Split
											</label>
											<label class="radio-inline">
												<input type="radio" id="csp" value="3" name="compensation">Cash
											</label>
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field kv-claim-grid-wide" id="claimDetail" style="display:none">
									<div class="form-group">
										<label for="staff-original-claim-number">Check Number</label>
										<input type="text" id="staff-original-claim-number" name="claim_detail" class="form-control" value="{{ old('claim_detail') }}">
									</div>
								</div>
								<div class="kv-claim-grid-field kv-claim-grid-wide">
									<div class="form-group">
										<label>Address <span class="text-danger">*</span></label>
										<div>
											<textarea class="form-control fetch_results" name="address" id="address" rows="1" style="min-height:48px"></textarea>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- right side -->
				<div class="col-md-6 col-12 claim-right-column">
					<div class="claim-card claim-items-card" style="margin-bottom: 15px;">
						<div class="claim-card-heading claim-items-heading" l>
							<div>
								<h4>DESCRIBE ITEM(S):</h4>
							</div>
							<div class="claim-items-tools">
								<div style="display: flex; align-items: center; gap: 10px;">
									<label for="total_desc" style="color: #fff; margin-bottom: 0px;">Total</label>
									<div style="display: flex; align-items: center; gap: 10px;">
										<span>$</span><input type="text" readonly name="total_desc" id="total_desc" class="form-control currency">
										@if ($errors->has('total_desc'))<span class="help-block"><strong>{{ $errors->first('total_desc') }}</strong></span>@endif
									</div>
								</div>
								<div>
									<a class="btn btn-danger btn-sm pull-right garmentdis_add add-btn add_decription">+ Add More</a>
								</div>
							</div>
						</div>
						<div class="claim-card-body">
							<div class="claim-items-scroll">
								<table class="table table-striped kv-claim-items-table" id="search_table">
									<thead>
										<tr>
											<th>ITEM DESCRIPTION <span class="text-danger">*</span></th>
											<th>MATERIAL <span class="text-danger">*</span></th>
											<th>COLOR <span class="text-danger">*</span></th>
											<th>DATE PURCHASED <span class="text-danger">*</span></th>
											<th>PURCHASE LOCATION <span class="text-danger">*</span></th>
											<th>AMOUNT PAID <span class="text-danger">*</span></th>
											<th>ACTION</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td><input type="text" name="item_desc[]" class="form-control"></td>
											<td><input type="text" name="material[]" class="form-control"></td>
											<td><input type="text" name="color[]" class="form-control"></td>
											<td><input type="text" name="date_purchase[]" class="form-control datepicker"></td>
											<td><input type="text" name="purchase_location[]" class="form-control"></td>
											<td>
												<div style="position:relative;"><span class="dolor" style="font-size: var(--kv-text-caption, 12px);">$</span>
													<input type="text" name="amount_paid[]" class="form-control amount_paid currency" onkeypress="return validateFloatKeyPress(this,event);">
												</div>
											</td>
											<td>
												<button type="button" aria-label="Remove item" onclick="remove_this(this)" class="v-btn v-btn-primary btn-xs" style="background-color: #17385c; color: #fff;"><i class="fa fa-trash"></i></button>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="claim-column" style="margin-bottom: 0">
						<div class="claim-card">
							<div class="claim-card-heading">
								<h4>Claim total and proof of purchase</h4>
							</div>
							<div class="claim-card-body">
								<div style="padding: 10px; border: 1px solid #e1e8f1; border-radius: 8px; background: #f8fafc;">
									<p><b>PROOF OF PURCHASE (one of the following):</b> 1) Original or duplicate receipt from store, 2) Itemized credit card receipt, or 3) Monthly statement from store where purchased</p>
									<p>Customer is responsible to ensure this form is filled out completely and legibly. Store Credit will be added to Customer account or check is mailed to the home address listed above
										within ten (10) business days of final resolution. Copies of this document are not provided.
									</p>
									<p>The statements I made above are true and correct.</p>
								</div>

								<div style="margin: 10px 0; padding: 10px; border: 1px solid #e1e8f1; border-radius: 8px; background: #f8fafc;">
									<p style="margin-bottom: 0">After allowing for depreciation from age and wear, I would be willing to accept $
										<input type="text" name="proof_purchase" class="currency kv-claim-proof-amount" aria-label="Proposed settlement amount"> <span aria-hidden="true">*</span>@if ($errors->has('proof_purchase'))
										<span class="help-block">
											<strong>{{ $errors->first('proof_purchase') }}</strong>
										</span>
										@endif
										as full settlement of this claim. I acknowledge that this listed amount is an offer made
										by me to be considered by ZIPS. Please note that once the claim is resolved, the item(s), for which you received compensation will remain in our possession.
									</p>
								</div>

							</div>
							<div class="button-amount-box" style="display: flex; align-items: center; justify-content: center; gap: 10px; margin: 0 auto 8px;">
								<h5 style="font-weight: 600; margin-top: 5px">Approved Amount *</h5>
								<div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
									<h5 style="margin-top: 5px">$</h5>
									<input type="number" class="form-control" aria-label="Approved Amount" placeholder="After submission" disabled />
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row claim-equal-height">
				<div class="col-md-12 col-12 claim-column">
					<div class="claim-card">
						<div class="claim-card-heading">
							<h4>FOR OFFICE USE ONLY:</h4>
						</div>
						<div class="claim-card-body">
							<div class="kv-claim-office-grid">
								<div class="kv-claim-grid-field">
									<div class="form-group">
										<label>Store #</label>
										<div>
											<input type="text" name="store" readonly value="{{ $locVal }}" class="form-control">
										</div>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<label>Store Owner/Manager:</label>
									<div>
										<input type="text" name="store_owner_manager" class="form-control">
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<label>Receipts Attached: *</label>
									<div class="kv-claim-options">
										<label class="radio-inline">
											<input type="radio" id="csp" value="1" name="receipts_attached" style="margin-top:0">Yes
										</label>
										<label class="radio-inline">
											<input type="radio" id="csp" value="0" name="receipts_attached" style="margin-top:0">No
										</label>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<label>Claim Type:</label>
									<div class="kv-claim-options">
										<label class="radio-inline">
											<input type="radio" id="ct1" name="claim_type" value="1" style="margin-top:0">Missing Item
										</label>
										<label class="radio-inline">
											<input type="radio" id="ct2" name="claim_type" value="2" style="margin-top:0">Missing Order
										</label>
										<label class="radio-inline">
											<input type="radio" id="ct3" name="claim_type" value="3" style="margin-top:0">Damaged Item
										</label>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<label>Item Returned to Customer </label>
									<div class="kv-claim-options">
										<label class="radio-inline">
											<input type="radio" value="1" name="item_return" style="margin-top:0">Yes
										</label>
										<label class="radio-inline">
											<input type="radio" value="0" name="item_return" style="margin-top:0">No
										</label>
									</div>
								</div>
							</div>
							<div class="kv-claim-office-bottom">
								<div class="kv-claim-grid-field">
									<label>Comments/Damage Description:</label>
									<div>
										<textarea name="damaged_desc" style="height:40px!important;" class="form-control animated"></textarea>
									</div>
								</div>
								<div class="kv-claim-grid-field">
									<label>Resolution:</label>
									<div>
										<select class="form-control" id="resolution_id" name="resolution">
											<option value="">Select</option>
											<option value="check" {{ old('resolution') == 'check' ? 'selected' : '' }}>Check</option>
											<option value="storeCredit" {{ old('resolution') == 'storeCredit' ? 'selected' : '' }}>Store Credit</option>
											<option value="checkstorecredit" {{ old('resolution') == 'checkstorecredit' ? 'selected' : '' }}>Check and Store Credit</option>
											<option value="cash" {{ old('resolution') == 'cash' ? 'selected' : '' }}>Cash</option>

										</select>
									</div>
								</div>
								<div class="kv-claim-office-payments">
									<div class="row" id="div_check" style="display:none;">
										<div class="col-md-3">
											<div style="margin-top: 20px;">
												<label class="radio-inline">
													<input type="radio" id="csp" value="1" name="resolution_check_pickup_mail" class="bigger_radio" style="margin-top:0">
													Pick Up
												</label>
												<label class="radio-inline">
													<input type="radio" id="csp" value="0" name="resolution_check_pickup_mail" class="bigger_radio" style="margin-top:0">
													Mail
												</label>
											</div>
										</div>
										<div class="col-md-3">
											<label>Check Amount:</label>
											<div>
												<input type="text" name="check_amount" class="form-control currency" onkeypress="return validateFloatKeyPress(this,event);">
											</div>
										</div>
										<div class="col-md-3">
											<label>Check Date:</label>
											<div>
												<input type="text" name="credit_amount" class="form-control datepicker ownerCheckValue">
											</div>
										</div>
										<div class="col-md-3">
											<label>Check#:</label>
											<div>
												<input type="text" name="resolution_check" class="form-control ownerCheckValue">
											</div>
										</div>
									</div>
									<div class="row" id="div_storeCredit" style="display:none;">
										<div class="col-md-4">
											<label>Credit Amount</label>
											<div>
												<input type="text" name="resolution_store_credit_amount" class="form-control currency" onkeypress="return validateFloatKeyPress(this,event);">
											</div>
										</div>
										<div class="col-md-4">
											<label>Store Credit Added Date:</label>
											<div>
												<input type="text" name="resolution_store_credit_added" class="form-control datepicker">
											</div>
										</div>
										<div class="col-md-4">
											<label>Store Credit Number</label>
											<div>
												<input type="text" name="resolution_store_credit_check_date" class="form-control">
											</div>
										</div>
									</div>
									<div class="row" id="div_checkstoreCredit" style="display:none;">
										<div class="col-md-3">
											<div style="margin-top: 20px;">
												<label class="radio-inline">
													<input type="radio" id="csp" value="1" name="resolution_check_store_credit_pickup_mail" class="bigger_radio" style="margin-top:0">
													Pick Up
												</label>
												<label class="radio-inline">
													<input type="radio" id="csp" value="0" name="resolution_check_store_credit_pickup_mail" class="bigger_radio" style="margin-top:0">
													Mail
												</label>
											</div>
										</div>
										<div class="col-md-9">
											<div class="row">
												<div class="col-md-4">
													<label>Check Amount:</label>
													<div>
														<input type="text" name="resolution_check_store_credit_added_amount" class="form-control currency" onkeypress="return validateFloatKeyPress(this,event);">
													</div>
												</div>
												<div class="col-md-4">
													<label>Check Date:</label>
													<div>
														<input type="text" name="resolution_check_store_credit_added" class="form-control datepicker ownerCheckValue">
													</div>
												</div>
												<div class="col-md-4">
													<label>Check#:</label>
													<div>
														<input type="text" name="resolution_check_store_credit_check" class="form-control ownerCheckValue">
													</div>
												</div>
												<div class="col-md-4">
													<label>Credit Amount</label>
													<div>
														<input type="text" name="resolution_check_store_credit_check_credit_amount" class="form-control currency" onkeypress="return validateFloatKeyPress(this,event);">
													</div>
												</div>
												<div class="col-md-4">
													<label>Store Credit Added Date:</label>
													<div>
														<input type="text" name="resolution_check_store_credit_check_date" class="form-control datepicker">
													</div>
												</div>
												<div class="col-md-4">
													<label>Store Credit Number</label>
													<div>
														<input type="text" name="resolution_check_store_credit_check_credit_number" class="form-control">
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row" id="div_cash" style="display:none;">
										<div class="col-md-4">
											<label>Cash Amount:</label>
											<div>
												<input type="text" name="resolution_cash_paid_amount" class="form-control currency" onkeypress="return validateFloatKeyPress(this,event);">
											</div>
										</div>
										<div class="col-md-4">
											<label>Paid By:</label>
											<div>
												<input type="text" name="resolution_cash_paid" class="form-control">
											</div>
										</div>
										<div class="col-md-4">
											<label>Paid Date:</label>
											<div>
												<input type="text" name="resolution_cash_paid_date" class="form-control datepicker">
											</div>
										</div>
									</div>
								</div>
							</div>

							<div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin: 10px auto;">
								<button type="submit" class="v-btn v-btn-primary" id="upBtn">Add</button>
								@if(in_array($userRole, ['Owner', 'Supervisor', 'Employee'], true))
								<button type="button" class="v-btn v-btn-primary add-btn" id="openClaimHandoff">Send Link to Customer</button>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
			@if(in_array($userRole, ['Owner', 'Supervisor', 'Employee'], true))
			<div class="alert alert-danger text-left" id="claimHandoffErrors" role="alert" tabindex="-1" hidden></div>
			@endif
		</form>
		@if(in_array($userRole, ['Owner', 'Supervisor', 'Employee'], true))
		@include('reimbursements.claim-handoff-dialog')
		@endif
	</div>
</section>
<!-- sandeep js -->

<script type="text/javascript">
	$(document).ready(function() {
		// initialize table
		$('.add_decription').click(function() {
			var appendTxt = '<tr><td><input type="text" name="item_desc[]" class="form-control"></td><td><input type="text" name="material[]" class="form-control"></td><td><input type="text" name="color[]" class="form-control"></td><td><input type="text" name="date_purchase[]" class="form-control dp"></td><td><input type="text" name="purchase_location[]" class="form-control"></td><td><div style="position:relative;"><span class="dolor">$</span><input type="text" name="amount_paid[]" class="form-control amount_paid currency" onkeypress="return validateFloatKeyPress(this,event);"></div></td><td><ul class="inline"><li><a class="v-btn v-btn-primary btn-xs" onclick="remove_this(this)"><i class="fa fa-trash"></i></a></li></ul></td></tr>';

			$('#search_table tbody').append(appendTxt);
			$('.currency').currencyFormat();

			$(".dp").datepicker({

				format: 'mm/dd/yyyy',

			});
		});

	});
</script>

<script type="text/javascript">
	$(function() {
		$('#div_check').hide();

		$('#resolution_id').change(function() {
			if ($('#resolution_id').val() == 'check') {
				$('#div_check').show();


			} else {
				$('#div_check').hide();

			}
		});
	});
</script>
<script type="text/javascript">
	$(function() {
		$('#div_storeCredit').hide();
		$('#resolution_id').change(function() {
			if ($('#resolution_id').val() == 'storeCredit') {
				$('#div_storeCredit').show();
			} else {
				$('#div_storeCredit').hide();
			}
		});
	});
</script>
<script type="text/javascript">
	$(function() {
		$('#div_checkstoreCredit').hide();
		$('#resolution_id').change(function() {
			if ($('#resolution_id').val() == 'checkstorecredit') {
				$('#div_checkstoreCredit').show();
			} else {
				$('#div_checkstoreCredit').hide();
			}
		});
	});
</script>

<script src="{{ asset('/js/auto-resize.js') }}"></script>
<script type="text/javascript">
	$(function() {
		$('#div_cash').hide();
		$('#resolution_id').change(function() {
			if ($('#resolution_id').val() == 'cash') {
				$('#div_cash').show();
			} else {
				$('#div_cash').hide();
			}
		});
	});

	function remove_this(x)

	{

		$(x).parents("tr").remove();
		sumValue();
		return false;

	}
	$("#telephone_number").inputmask({
		"mask": "(999) 999-9999"
	});
	$(function() {
		$('.animated').autosize({});
	});


	$(document).on("change", ".amount_paid", function() {
		sumValue();
	});


	function sumValue() {
		var sumtotal = 0;
		$(".amount_paid").each(function() {
			sumtotal += +$(this).val();
			sum = parseFloat(sumtotal).toFixed(2);
		});
		$("#total_desc").val(sum);
	}
	(function($) {
		$.fn.currencyFormat = function() {
			this.each(function(i) {
				$(this).change(function(e) {
					if (isNaN(parseFloat(this.value))) return;
					this.value = parseFloat(this.value).toFixed(2);
				});
			});
			return this;
		}
	})(jQuery);


	$(function() {
		$('.currency').currencyFormat();
	});

	function switchVar() {
		if ($("#ct3").prop("checked"))
			$("#dam_desc").show();
		else
			$("#dam_desc").hide();
	}

	function switchClaim() {
		if ($("#cc1").prop("checked"))
			$("#claimDetail").show();
		else
			$("#claimDetail").hide();
	}

	$(document).ready(function() {
		switchVar();
		switchClaim();
		$("input[name=claim_type]").change(switchVar);
		$("input[name=original_claim_check]").change(switchClaim);

		$(".numbersOnly").keypress(function(e) {
			if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
				//display error message
				//$("#errmsg").html("Only Numeric digits").show().fadeOut("slow");
				return false;
			}
		});


		var valuecheck = $(".ownerCheck").val();
		if (!(valuecheck == 'Owner')) {
			$(".ownerCheckValue").attr("disabled", "disabled");
		}





	});



	function validateFloatKeyPress(el, evt) {
		var charCode = (evt.which) ? evt.which : event.keyCode;
		var number = el.value.split('.');
		if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		//just one dot
		if (number.length > 1 && charCode == 46) {
			return false;
		}
		//get the carat position
		var caratPos = getSelectionStart(el);
		var dotPos = el.value.indexOf(".");
		if (caratPos > dotPos && dotPos > -1 && (number[1].length > 1)) {
			return false;
		}
		return true;
	}

	//thanks: http://javascript.nwbox.com/cursor_position/
	function getSelectionStart(o) {
		if (o.createTextRange) {
			var r = document.selection.createRange().duplicate()
			r.moveEnd('character', o.value.length)
			if (r.text == '') return o.value.length
			return o.value.lastIndexOf(r.text)
		} else return o.selectionStart
	}
</script>
<style type="text/css">
	.dolor {
		position: absolute;
		left: -12px;
		top: 5px;
	}


	.loass_container .radio-inline input[type=radio] {
		width: 1.3em;
		height: 1.3em;
		margin-top: 1px;

	}
</style>
@endsection