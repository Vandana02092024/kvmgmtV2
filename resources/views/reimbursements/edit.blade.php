@extends('layouts.layout')

@section('content')
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@include('reimbursements.claim-datepicker')
@include('reimbursements.claim-card-styles')
<style>
    @media screen {
        #myform .claim-items-card { height: 260px; max-height: 260px; overflow: hidden; }
        #myform .claim-items-scroll thead th { font-size: .75em; white-space: nowrap; }
    }
    #myform .claim-items-card { margin-bottom: 15px; }
    #myform .claim-items-scroll td:last-child ul { margin: 0; padding: 0; }
    #myform .kv-claim-remove-item { background-color: #17385c; color: #fff; }
    #myform .kv-edit-claim-approval-meta { flex: 0 0 100%; text-align: center; }
    #myform .bigger_radio_label { padding: 8px 0 0 22px; }
    #myform .bigger_radio { width: 1.5em; height: 1.5em; margin-left: -22px; }
</style>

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
                            <a class="v-btn v-btn-primary kv-claim-pdf" target="_blank" href="{{ url('/rembursementPdf/' . $reimbursement->id) }}">PDF</a>
                        </span>
                    </h3>
                </div>

            </div>

        </div>
        {!! Form::model($reimbursement, ['url' => url('/reimbursement/' . $reimbursement->id), 'method' => 'PUT', 'id' => 'myform', 'class' => 'kv-claim-card-form']) !!}
            {!! Form::hidden('id', $reimbursement->id, ['class' => 'form-control']) !!}
            {!! Form::hidden('userRole', $userRole, ['class' => 'form-control ownerCheck']) !!}
            {!! Form::hidden('userid', $reimbursement->user_id) !!}
            {!! Form::hidden('zip_type', $reimbursement->zip_type ?? 0) !!}
            {!! Form::hidden('report_id', $reimbursement->report_id) !!}
            <div class="row claim-equal-height">
                <div class="col-md-6 col-12 claim-column">
                    <div class="claim-card">
                        <div class="claim-card-heading"><h4>Claim and customer details</h4></div>
                        <div class="claim-card-body">
                            <div class="kv-claim-details-grid">
                                <div class="kv-claim-grid-field form-group {{ $errors->has('today_date') ? ' has-error' : '' }}>
                                    <label>Today’s Date <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        <input type="text" readonly value="<?php echo date('m/d/Y', strtotime($reimbursement->today_date));?>" name="today_date" class="form-control dp">
                                        @if ($errors->has('today_date'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('today_date') }}</strong>
                                            </span>
                                        @endif

                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('claim_check') ? ' has-error' : '' }}">
                                    <label>Claim Check # <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>

                                        {!! Form::text('claim_check', null, ['class' => 'form-control']) !!}
                                        @if ($errors->has('claim_check'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('claim_check') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('claim_check_date') ? ' has-error' : '' }}">
                                    <label>Claim Check Date <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>

                                        {!! Form::text('claim_check_date', null, ['class' => 'form-control datepicker']) !!}
                                        @if ($errors->has('claim_check_date'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('claim_check_date') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('special_claim_check') ? ' has-error' : '' }}">
                                    <label>Special Claim Check # (if any)</label>
                                    <div>

                                        {!! Form::text('special_claim_check', null, ['class' => 'form-control']) !!}
                                        @if ($errors->has('special_claim_check'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('special_claim_check') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('first_name') ? ' has-error' : '' }}">
                                    <label>First Name <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        {!! Form::text('first_name', null, ['class' => 'form-control fetch_results','id' => 'customer_name']) !!}

                                        @if ($errors->has('first_name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('first_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('last_name') ? ' has-error' : '' }}">
                                    <label>Last Name <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        {!! Form::text('last_name', null, ['class' => 'form-control fetch_results','id' => 'customer_last_name']) !!}
                                        @if ($errors->has('last_name'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('last_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('email_address') ? ' has-error' : '' }}">
                                    <label>Email Address <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        <div>
                                            {!! Form::text('email_address', null, ['class' => 'form-control fetch_results']) !!}

                                            @if ($errors->has('email_address'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('email_address') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('telephone_number') ? ' has-error' : '' }}">
                                    <label>Telephone Number <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        {!! Form::text('telephone_number', null, ['class' => 'form-control fetch_results',"data-mask" => "(999) 999-9999",'id' => 'telephone_number']) !!}

                                        @if ($errors->has('telephone_number'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('telephone_number') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('address') ? ' has-error' : '' }}">
                                    <label>Address <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        {!! Form::textarea('address', null, ['class' => 'form-control fetch_results','rows' => 1,'id' => 'address']) !!}

                                        @if ($errors->has('address'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('address') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('city') ? ' has-error' : '' }}">
                                    <label>City <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>

                                        {!! Form::text('city', null, ['class' => 'form-control fetch_results','id' => 'city']) !!}
                                        @if ($errors->has('city'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('city') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('state') ? ' has-error' : '' }}">
                                    <label>State <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        <select name="state" class="form-control fetch_results" id = "state">
                                            <option value="">Select State</option>
                                            <option value="Alabama" @selected(old('state', $reimbursement->state) === 'Alabama')>Alabama</option>
                                            <option value="Alaska" @selected(old('state', $reimbursement->state) === 'Alaska')>Alaska</option>
                                            <option value="Arizona" @selected(old('state', $reimbursement->state) === 'Arizona')>Arizona</option>
                                            <option value="Arkansas" @selected(old('state', $reimbursement->state) === 'Arkansas')>Arkansas</option>
                                            <option value="California" @selected(old('state', $reimbursement->state) === 'California')>California</option>
                                            <option value="Colorado" @selected(old('state', $reimbursement->state) === 'Colorado')>Colorado</option>
                                            <option value="Connecticut" @selected(old('state', $reimbursement->state) === 'Connecticut')>Connecticut</option>
                                            <option value="Delaware" @selected(old('state', $reimbursement->state) === 'Delaware')>Delaware</option>
                                            <option value="District of Columbia" @selected(old('state', $reimbursement->state) === 'District of Columbia')>District of Columbia</option>
                                            <option value="Florida" @selected(old('state', $reimbursement->state) === 'Florida')>Florida</option>
                                            <option value="Georgia" @selected(old('state', $reimbursement->state) === 'Georgia')>Georgia</option>
                                            <option value="Hawaii" @selected(old('state', $reimbursement->state) === 'Hawaii')>Hawaii</option>
                                            <option value="Idaho" @selected(old('state', $reimbursement->state) === 'Idaho')>Idaho</option>
                                            <option value="Illinois" @selected(old('state', $reimbursement->state) === 'Illinois')>Illinois</option>
                                            <option value="Indiana" @selected(old('state', $reimbursement->state) === 'Indiana')>Indiana</option>
                                            <option value="Iowa" @selected(old('state', $reimbursement->state) === 'Iowa')>Iowa</option>
                                            <option value="Kansas" @selected(old('state', $reimbursement->state) === 'Kansas')>Kansas</option>
                                            <option value="Kentucky" @selected(old('state', $reimbursement->state) === 'Kentucky')>Kentucky</option>
                                            <option value="Louisiana" @selected(old('state', $reimbursement->state) === 'Louisiana')>Louisiana</option>
                                            <option value="Maine" @selected(old('state', $reimbursement->state) === 'Maine')>Maine</option>
                                            <option value="Maryland" @selected(old('state', $reimbursement->state) === 'Maryland')>Maryland</option>
                                            <option value="Massachusetts" @selected(old('state', $reimbursement->state) === 'Massachusetts')>Massachusetts</option>
                                            <option value="Michigan" @selected(old('state', $reimbursement->state) === 'Michigan')>Michigan</option>
                                            <option value="Minnesota" @selected(old('state', $reimbursement->state) === 'Minnesota')>Minnesota</option>
                                            <option value="Mississippi" @selected(old('state', $reimbursement->state) === 'Mississippi')>Mississippi</option>
                                            <option value="Missouri" @selected(old('state', $reimbursement->state) === 'Missouri')>Missouri</option>
                                            <option value="Montana" @selected(old('state', $reimbursement->state) === 'Montana')>Montana</option>
                                            <option value="Nebraska" @selected(old('state', $reimbursement->state) === 'Nebraska')>Nebraska</option>
                                            <option value="Nevada" @selected(old('state', $reimbursement->state) === 'Nevada')>Nevada</option>
                                            <option value="New Hampshire" @selected(old('state', $reimbursement->state) === 'New Hampshire')>New Hampshire</option>
                                            <option value="New Jersey" @selected(old('state', $reimbursement->state) === 'New Jersey')>New Jersey</option>
                                            <option value="New Mexico" @selected(old('state', $reimbursement->state) === 'New Mexico')>New Mexico</option>
                                            <option value="New York" @selected(old('state', $reimbursement->state) === 'New York')>New York</option>
                                            <option value="North Carolina" @selected(old('state', $reimbursement->state) === 'North Carolina')>North Carolina</option>
                                            <option value="North Dakota" @selected(old('state', $reimbursement->state) === 'North Dakota')>North Dakota</option>
                                            <option value="Ohio" @selected(old('state', $reimbursement->state) === 'Ohio')>Ohio</option>
                                            <option value="Oklahoma" @selected(old('state', $reimbursement->state) === 'Oklahoma')>Oklahoma</option>
                                            <option value="Oregon" @selected(old('state', $reimbursement->state) === 'Oregon')>Oregon</option>
                                            <option value="Pennsylvania" @selected(old('state', $reimbursement->state) === 'Pennsylvania')>Pennsylvania</option>
                                            <option value="Rhode Island" @selected(old('state', $reimbursement->state) === 'Rhode Island')>Rhode Island</option>
                                            <option value="South Carolina" @selected(old('state', $reimbursement->state) === 'South Carolina')>South Carolina</option>
                                            <option value="South Dakota" @selected(old('state', $reimbursement->state) === 'South Dakota')>South Dakota</option>
                                            <option value="Tennessee" @selected(old('state', $reimbursement->state) === 'Tennessee')>Tennessee</option>
                                            <option value="Texas" @selected(old('state', $reimbursement->state) === 'Texas')>Texas</option>
                                            <option value="Utah" @selected(old('state', $reimbursement->state) === 'Utah')>Utah</option>
                                            <option value="Vermont" @selected(old('state', $reimbursement->state) === 'Vermont')>Vermont</option>
                                            <option value="Virginia" @selected(old('state', $reimbursement->state) === 'Virginia')>Virginia</option>
                                            <option value="Washington" @selected(old('state', $reimbursement->state) === 'Washington')>Washington</option>
                                            <option value="West Virginia" @selected(old('state', $reimbursement->state) === 'West Virginia')>West Virginia</option>
                                            <option value="Wisconsin" @selected(old('state', $reimbursement->state) === 'Wisconsin')>Wisconsin</option>
                                            <option value="Wyoming" @selected(old('state', $reimbursement->state) === 'Wyoming')>Wyoming</option>
                                        </select>
                                    </div>
                                    @if ($errors->has('state'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('state') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('zip_code') ? ' has-error' : '' }}">
                                    <label>Zip Code <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div>
                                        <div>
                                            {!! Form::text('zip_code', null, ['class' => 'form-control numbersOnly fetch_results','onKeyPress' => "if(this.value.length==5) return false;",'id' => 'zip' ]) !!}

                                            @if ($errors->has('zip_code'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('zip_code') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('original_claim_check') ? ' has-error' : '' }}">
                                    <label>Do you have your original Claim check? </label>
                                    <div class="kv-claim-options">
                                        <label class="radio-inline">
                                            {!! Form::radio('original_claim_check', '1', true,['id' => 'cc1']) !!}
                                            Yes
                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('original_claim_check', '0', true,['id' => 'cc2']) !!}
                                            No
                                        </label>
                                    </div>
                                    @if ($errors->has('original_claim_check'))<span class="help-block"><strong>{{ $errors->first('original_claim_check') }}</strong></span>@endif
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('item') ? ' has-error' : '' }}">
                                    <label>Item was? <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div class="kv-claim-options kv-claim-options-paired">
                                        <label class="radio-inline">
                                            {!! Form::radio('item', '1', true) !!}
                                            Dry Cleaned

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('item', '0', true) !!}
                                            Laundered

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('item', '2', true) !!}
                                            Alterations

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('item', '3', true) !!}
                                            Household

                                        </label>
                                    </div>
                                    @if ($errors->has('item'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('item') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('compensation') ? ' has-error' : '' }}">
                                    <label>Compensation</label>
                                    <div class="kv-claim-options kv-claim-options-paired">
                                        <label class="radio-inline">
                                            {!! Form::radio('compensation', '1', true) !!}
                                            Store Credit

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('compensation', '0', true) !!}
                                            Check

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('compensation', '2', true) !!}
                                            Split

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('compensation', '3', true) !!}
                                            Cash

                                        </label>
                                    </div>
                                    @if ($errors->has('compensation'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('compensation') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div id="claimDetail" class="kv-claim-grid-field form-group kv-claim-grid-wide {{ $errors->has('claim_detail') ? ' has-error' : '' }}" style="display:none">
                                    <label>Check Number</label>
                                    <div>
                                        {!! Form::text('claim_detail', null, ['class' => 'form-control numbersOnly']) !!}
                                        &nbsp;<span id="errmsg"></span>
                                        @if ($errors->has('claim_detail'))<span class="help-block"><strong>{{ $errors->first('claim_detail') }}</strong></span>@endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-12 claim-right-column">
                    <div class="claim-card claim-items-card">
                        <div class="claim-card-heading claim-items-heading">
                            <h4>DESCRIBE ITEM(S):</h4>
                            <div class="claim-items-tools">
                                <div class="claim-items-total {{ $errors->has('total_desc') ? 'has-error' : '' }}">
                                    <label for="total_desc">Total</label>
                                    <span>$</span>{!! Form::text('total_desc', null, ['class' => 'form-control currency', 'readonly', 'id' => 'total_desc']) !!}
                                    @error('total_desc')<span class="help-block"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <button type="button" class="btn btn-danger btn-sm garmentdis_add add-btn add_decription">+ Add More</button>
                            </div>
                        </div>
                        <div class="claim-card-body">
                            <div class="claim-items-scroll">
                                <table class="table table-striped kv-claim-items-table" id="search_table">

                                    <thead>

                                        <tr>

                                            <th>ITEM DESCRIPTION <span class="text-danger" aria-hidden="true">*</span></th>
                                            <th>MATERIAL <span class="text-danger" aria-hidden="true">*</span></th>
                                            <th>COLOR <span class="text-danger" aria-hidden="true">*</span></th>
                                            <th>DATE PURCHASED <span class="text-danger" aria-hidden="true">*</span></th>
                                            <th>PURCHASE LOCATION <span class="text-danger" aria-hidden="true">*</span></th>
                                            <th>AMOUNT PAID <span class="text-danger" aria-hidden="true">*</span></th>



                                            <th>ACTION</th>

                                        </tr>

                                    </thead>

                                    <tbody>
                                        @foreach($description as $value)
                                            <tr>
                                                <td>
                                                    <input type="hidden" name="gdid[]" value="{{ $value->id }}">
                                                    {!! Form::text('item_desc'.$value->id, $value->item_desc, ['class' => 'form-control']) !!}
                                                </td>
                                                <td>
                                                    {!! Form::text('material'.$value->id, $value->material, ['class' => 'form-control']) !!}
                                                </td>
                                                <td>
                                                    {!! Form::text('color'.$value->id, $value->color, ['class' => 'form-control']) !!}
                                                </td>
                                                <td>
                                                    {!! Form::text('date_purchase'.$value->id, $value->date_purchase, ['class' => 'form-control datepicker']) !!}
                                                </td>
                                                <td>
                                                    {!! Form::text('purchase_location'.$value->id, $value->purchase_location, ['class' => 'form-control']) !!}

                                                </td>
                                                <td>
                                                    <div style="position:relative;"><span class="dolor">$</span>
                                                        {!! Form::text('amount_paid'.$value->id, $value->amount_paid, ['class' => 'form-control amount_paid currency','onkeypress'=>"return validateFloatKeyPress(this,event);"]) !!}
                                                    </div>
                                                </td>



                                                <td>
                                                    <ul class="inline">
                                                        <li><button type="button" class="v-btn v-btn-primary btn-xs kv-claim-remove-item" aria-label="Remove item" onclick="if(confirm('Are you sure?')) delete_row(this,{{ $value->id }});"><i class="fa fa-trash" aria-hidden="true"></i></button></li>
                                                    </ul>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="claim-column" style="margin-bottom:0">
                        <div class="claim-card">
                            <div class="claim-card-heading"><h4>Claim total and proof of purchase</h4></div>
                            <div class="claim-card-body">
                                <div class="claim-terms-box">
                                    <p><b>PROOF OF PURCHASE (one of the following):</b> 1) Original or duplicate receipt from store, 2) Itemized credit card receipt, or 3) Monthly statement from store where purchased</p>
                                    <p>Customer is responsible to ensure this form is filled out completely and legibly. Store Credit will be added to Customer account or check is mailed to the home address listed above within ten (10) business days of final resolution. Copies of this document are not provided.</p>
                                    <p>The statements I made above are true and correct.</p>
                                </div>
                                <div class="claim-terms-box {{ $errors->has('proof_purchase') ? 'has-error' : '' }}">
                                    <p>After allowing for depreciation from age and wear, I would be willing to accept $
                                        {!! Form::text('proof_purchase', null, ['class' => 'currency kv-claim-proof-amount', 'aria-label' => 'Proposed settlement amount']) !!}
                                        <span aria-hidden="true">*</span> as full settlement of this claim. I acknowledge that this listed amount is an offer made by me to be considered by ZIPS. Please note that once the claim is resolved, the item(s), for which you received compensation will remain in our possession.</p>
                                    @error('proof_purchase')<span class="help-block"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            @if($flag == 1)
                                <div class="claim-approval button-amount-box {{ $errors->has('approved_amount') ? 'has-error' : '' }}">
                                    <label for="approved_amount">Approved Amount <span aria-hidden="true">*</span></label>
                                    <span>$</span>{!! Form::text('approved_amount', null, ['class' => 'form-control', 'id' => 'approved_amount']) !!}
                                    <div class="kv-claim-header-actions">
                                        <button type="button" class="v-btn v-btn-primary add-btn" onclick="editable()">Edit</button>
                                        <button type="button" class="v-btn v-btn-primary add-btn" id="disablebutton" onclick="approve()">Approve</button>
                                    </div>
                                    @error('approved_amount')<span class="help-block"><strong>{{ $message }}</strong></span>@enderror
                                    @if($reimbursement->approved_amount_user_name != '' && $reimbursement->approved_amount_date != '')
                                        <small class="kv-edit-claim-approval-meta">Amount approved by {{ $reimbursement->approved_amount_user_name }} on {{ $reimbursement->approved_amount_date }} at {{ $reimbursement->approved_amount_time }}</small>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="row claim-equal-height">
                <div class="col-md-12 claim-column">
                    <div class="claim-card">
                        <div class="claim-card-heading"><h4>FOR OFFICE USE ONLY:</h4></div>
                        <div class="claim-card-body">
                            <div class="kv-claim-office-grid">
                                <div class="kv-claim-grid-field form-group {{ $errors->has('store') ? ' has-error' : '' }}">
                                    <label>Store #</label>
                                    <div>

                                        {!! Form::text('store', null, ['class' => 'form-control','readonly']) !!}

                                    </div>
                                    @if ($errors->has('store'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('store') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('store_owner_manager') ? ' has-error' : '' }}">
                                    <label>Store Owner/Manager:</label>
                                    <div>
                                        {!! Form::text('store_owner_manager', null, ['class' => 'form-control']) !!}

                                        @if ($errors->has('store_owner_manager'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('store_owner_manager') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('receipts_attached') ? ' has-error' : '' }}">
                                    <label>Receipts Attached:  <span class="text-danger" aria-hidden="true">*</span></label>
                                    <div class="kv-claim-options">
                                        <label class="radio-inline">
                                            {!! Form::radio('receipts_attached', '1', true) !!}
                                            Yes

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('receipts_attached', '0', true) !!}
                                            No

                                        </label>
                                    </div>
                                    @if ($errors->has('receipts_attached'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('receipts_attached') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('claim_type') ? ' has-error' : '' }}">
                                    <label>Claim Type:</label>
                                    <div class="kv-claim-options">
                                        <label class="radio-inline">
                                            {!! Form::radio('claim_type', '1', true,['id' => 'ct1']) !!}
                                            Missing Item

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('claim_type', '2', true,['id' => 'ct2']) !!}
                                            Missing Order

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('claim_type', '3', true,['id' => 'ct3']) !!}
                                            Damaged Item

                                        </label>

                                    </div>
                                    @if ($errors->has('claim_type'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('claim_type') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('item_return') ? ' has-error' : '' }}">
                                    <label>Item Returned to Customer </label>
                                    <div class="kv-claim-options">
                                        <label class="radio-inline">
                                            {!! Form::radio('item_return', '1', true) !!}
                                            Yes

                                        </label>
                                        <label class="radio-inline">
                                            {!! Form::radio('item_return', '0', true) !!}
                                            No

                                        </label>
                                    </div>
                                    @if ($errors->has('item_return'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('item_return') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="kv-claim-office-bottom">
                                <div id="dam_desc" class="kv-claim-grid-field form-group {{ $errors->has('damaged_desc') ? ' has-error' : '' }}">
                                    <label>Comments/Damage Description:</label>
                                    <div>
                                        {!! Form::textarea('damaged_desc', null, ['class' => 'form-control animated','style'=>'height:40px']) !!}

                                        @if ($errors->has('damaged_desc'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('damaged_desc') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="kv-claim-grid-field form-group {{ $errors->has('resolution') ? ' has-error' : '' }}">
                                    <label>Resolution:</label>
                                    <div>

                                        <select class="form-control" name="resolution" id="resolution_id" >
                                            <option value="" >Select</option>
                                            <option value="check" @selected(old('resolution', $reimbursement->resolution) === 'check')>Check</option>
                                            <option value="storeCredit" @selected(old('resolution', $reimbursement->resolution) === 'storeCredit')>Store Credit</option>
                                            <option value="checkstorecredit" @selected(old('resolution', $reimbursement->resolution) === 'checkstorecredit')>Check and Store Credit</option>
                                            <option value="cash" @selected(old('resolution', $reimbursement->resolution) === 'cash')>Cash</option>
                                        </select>
                                    </div>
                                    @if ($errors->has('resolution'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('resolution') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="kv-claim-office-payments">
                                    <div id="div_check" class="kv-claim-grid-wide" style="display:none;">
                                        <div class="row">
                                            <div class="col-md-3 {{ $errors->has('resolution_check_pickup_mail') ? ' has-error' : '' }}">
                                                <div>
                                                    <label class="radio-inline bigger_radio_label">
                                                        {!! Form::radio('resolution_check_pickup_mail', '1', true,['class' => 'bigger_radio']) !!}
                                                        Pick Up

                                                    </label>
                                                    <label class="radio-inline bigger_radio_label">
                                                        {!! Form::radio('resolution_check_pickup_mail', '0', true,['class' => 'bigger_radio']) !!}
                                                        Mail

                                                    </label>
                                                </div>
                                                @if ($errors->has('resolution_check_pickup_mail'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('resolution_check_pickup_mail') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('check_amount') ? ' has-error' : '' }}">
                                                <label>Check Amount:</label>
                                                <div>
                                                    {!! Form::text('check_amount', null, ['class' => 'form-control currency','onkeypress'=>"return validateFloatKeyPress(this,event);"]) !!}

                                                    @if ($errors->has('check_amount'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('check_amount') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('credit_amount') ? ' has-error' : '' }}">
                                                <label>Check Date:</label>
                                                <div>
                                                    {!! Form::text('credit_amount', null, ['class' => 'form-control datepicker ownerCheckValue']) !!}

                                                    @if ($errors->has('credit_amount'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('credit_amount') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('resolution_check') ? ' has-error' : '' }}">
                                                <label> Check#:  </label>
                                                <div>
                                                    {!! Form::text('resolution_check', null, ['class' => 'form-control ownerCheckValue']) !!}

                                                    @if ($errors->has('resolution_check'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('resolution_check') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div id="div_storeCredit" class="kv-claim-grid-wide" style="display:none;">
                                        <div class="form-group row">
                                            <div class="col-md-3 {{ $errors->has('resolution_store_credit_amount') ? ' has-error' : '' }}">
                                                <label> Credit Amount </label>
                                                <div>
                                                    {!! Form::text('resolution_store_credit_amount', null, ['class' => 'form-control currency' ,'onkeypress'=>"return validateFloatKeyPress(this,event);"]) !!}

                                                    @if ($errors->has('resolution_store_credit_amount'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('resolution_store_credit_amount') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('resolution_store_credit_added') ? ' has-error' : '' }}">
                                                <div>
                                                    <label>Store Credit Added Date:</label>
                                                    <div>
                                                        {!! Form::text('resolution_store_credit_added', null, ['class' => 'form-control datepicker']) !!}


                                                    </div>
                                                    @if ($errors->has('resolution_store_credit_added'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('resolution_store_credit_added') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-md-3 {{ $errors->has('resolution_store_credit_check_date') ? ' has-error' : '' }}">
                                                <label> Store Credit Number  </label>
                                                <div>
                                                    {!! Form::text('resolution_store_credit_check_date', null, ['class' => 'form-control']) !!}

                                                    @if ($errors->has('resolution_store_credit_check_date'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('resolution_store_credit_check_date') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    <div id="div_checkstoreCredit" class="kv-claim-grid-wide" style="display:none;">
                                        <div class="form-group row">

                                            <div class="col-md-3 {{ $errors->has('resolution_check_store_credit_pickup_mail') ? ' has-error' : '' }}">
                                                <div>
                                                    <label class="radio-inline bigger_radio_label">
                                                        {!! Form::radio('resolution_check_store_credit_pickup_mail', '1', true,['class' => 'bigger_radio']) !!}
                                                        Pick Up
                                                    </label>
                                                    <label class="radio-inline bigger_radio_label">
                                                        {!! Form::radio('resolution_check_store_credit_pickup_mail', '0', true,['class' => 'bigger_radio']) !!}
                                                        Mail

                                                    </label>
                                                </div>
                                                @if ($errors->has('resolution_check_store_credit_pickup_mail'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('resolution_check_store_credit_pickup_mail') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('resolution_check_store_credit_added_amount') ? ' has-error' : '' }}">
                                                <div>
                                                    <label>Check Amount:</label>
                                                    <div>
                                                        {!! Form::text('resolution_check_store_credit_added_amount', null, ['class' => 'form-control currency' ,'onkeypress'=>"return validateFloatKeyPress(this,event);"]) !!}

                                                        @if ($errors->has('resolution_check_store_credit_added_amount'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('resolution_check_store_credit_added_amount') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('resolution_check_store_credit_added') ? ' has-error' : '' }}">
                                                <label> Check Date  </label>
                                                <div>

                                                    {!! Form::text('resolution_check_store_credit_added', null, ['class' => 'form-control datepicker ownerCheckValue']) !!}

                                                    @if ($errors->has('resolution_check_store_credit_added'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('resolution_check_store_credit_added') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-md-3 {{ $errors->has('resolution_check_store_credit_check') ? ' has-error' : '' }}">
                                                <label> Check#:  </label>
                                                <div>

                                                    {!! Form::text('resolution_check_store_credit_check', null, ['class' => 'form-control ownerCheckValue']) !!}

                                                    @if ($errors->has('resolution_check_store_credit_check'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('resolution_check_store_credit_check') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">


                                            <div class="col-md-3 col-md-offset-3 {{ $errors->has('resolution_check_store_credit_check_credit_amount') ? ' has-error' : '' }}">
                                                <label> Credit Amount:  </label>
                                                {!! Form::text('resolution_check_store_credit_check_credit_amount', null, ['class' => 'form-control currency' ,'onkeypress'=>"return validateFloatKeyPress(this,event);"]) !!}
                                                @if ($errors->has('resolution_check_store_credit_check_credit_amount'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('resolution_check_store_credit_check_credit_amount') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('resolution_check_store_credit_check_date') ? ' has-error' : '' }}">
                                                <label> Store Credit Added Date:  </label>
                                                {!! Form::text('resolution_check_store_credit_check_date', null, ['class' => 'form-control datepicker']) !!}
                                                @if ($errors->has('resolution_check_store_credit_check_date'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('resolution_check_store_credit_check_date') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="col-md-3 {{ $errors->has('resolution_check_store_credit_check_credit_number') ? ' has-error' : '' }}">
                                                <label>Store Credit Number:  </label>
                                                {!! Form::text('resolution_check_store_credit_check_credit_number', null, ['class' => 'form-control']) !!}
                                                @if ($errors->has('resolution_check_store_credit_check_credit_number'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('resolution_check_store_credit_check_credit_number') }}</strong>
                                                    </span>
                                                @endif
                                            </div>



                                        </div>



                                    </div>
                                    <div id="div_cash" class="kv-claim-grid-wide" style="display:none;margin-top:10px;">
                                        <div class="form-group row">
                                            <div class="col-md-3 {{ $errors->has('resolution_cash_paid_amount') ? ' has-error' : '' }}">
                                                <div>
                                                    <label>Cash Amount:</label>
                                                    <div>
                                                        {!! Form::text('resolution_cash_paid_amount', null, ['class' => 'form-control currency','onkeypress'=>"return validateFloatKeyPress(this,event);"]) !!}
                                                        @if ($errors->has('resolution_cash_paid_amount'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('resolution_cash_paid_date') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-3 {{ $errors->has('resolution_cash_paid') ? ' has-error' : '' }}">
                                                <div>
                                                    <label>Paid By:</label>
                                                    <div>
                                                        {!! Form::text('resolution_cash_paid', null, ['class' => 'form-control']) !!}

                                                        @if ($errors->has('resolution_cash_paid'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('resolution_cash_paid') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 {{ $errors->has('resolution_cash_paid_date') ? ' has-error' : '' }}">
                                                <div>
                                                    <label>Paid Date:</label>
                                                    <div>
                                                        {!! Form::text('resolution_cash_paid_date', null, ['class' => 'form-control datepicker']) !!}
                                                        @if ($errors->has('resolution_cash_paid_date'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('resolution_cash_paid_date') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>




                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <button type="submit" class="v-btn v-btn-primary add-btn" onclick="upbtn()" id="upBtn">UPDATE</button>
            </div>
        {!! Form::close() !!}
    </div>
</section>
<script type="text/javascript">
	function upbtn(){
		$('#upBtn').css('display','none');
	}
  $(document).ready(function() {
	  
	  $(".dp").datepicker({
			format: 'mm/dd/yyyy',
		});
	  
	  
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
<script src="{{ asset('/js/auto-resize.js') }}"></script> 
<script type="text/javascript">
$(function() {
$('#div_check').hide();
$('#div_storeCredit').hide();
$('#div_checkstoreCredit').hide();
$('#div_cash').hide();
$('#resolution_id').change(function(){
		//alert($('#resolution_id').val());
		
        if($('#resolution_id').val() == 'check') {
            $('#div_check').show(); 
			
        } else {
            $('#div_check').hide(); 
			
        } 
		
		if($('#resolution_id').val() == 'storeCredit') {
            $('#div_storeCredit').show(); 
        } else {
            $('#div_storeCredit').hide(); 
        } 
		
		if($('#resolution_id').val() == 'checkstorecredit') {
			
            $('#div_checkstoreCredit').show(); 
        } else {
            $('#div_checkstoreCredit').hide(); 
        } 
		
		if($('#resolution_id').val() == 'cash') {
			
            $('#div_cash').show(); 
        } else {
            $('#div_cash').hide(); 
        } 
    });
});



$( document ).ready(function() {
	
	if($('#resolution_id').val() == 'check') {
            $('#div_check').show(); 
			
        } else {
            $('#div_check').hide(); 
			
        } 
		
		if($('#resolution_id').val() == 'storeCredit') {
            $('#div_storeCredit').show(); 
        } else {
            $('#div_storeCredit').hide(); 
        } 
		
		if($('#resolution_id').val() == 'checkstorecredit') {
			
            $('#div_checkstoreCredit').show(); 
        } else {
            $('#div_checkstoreCredit').hide(); 
        } 
		
		if($('#resolution_id').val() == 'cash') {
			
            $('#div_cash').show(); 
        } else {
            $('#div_cash').hide(); 
        } 
	
});

function delete_row(x,id)
{
	
	var  token = $('input[name=_token]').val();
    $.ajax({
        type:       "POST",
        dataType:   "html",
        url:        "{{ url('/') }}/removeSub",
		headers: {'X-CSRF-TOKEN': token},
        data: {id: id},
        success:    function(data)
        {
						
            if(data == 'yes'){
            	$(x).parents("tr").remove();
            	alert('Item deleted successfully!');
				sumValue();
            }else{
            	alert('Can not deleted the item!');
            }
        }
    });
	
}
$("#telephone_number").inputmask({"mask": "(999) 999-9999"});
$(function(){
	
	$('.animated').autosize({append: ""});
});

$(document).on("change", ".amount_paid", function() {
   sumValue();
});	
function sumValue()
{
    var sumtotal = 0;
    $(".amount_paid").each(function(){
        sumtotal += +$(this).val();
    });
    $("#total_desc").val(sumtotal.toFixed(2));
}
function remove_this(x)

  {
	
  	$(x).parents("tr").remove();
	sumValue();
  	return false;

  } 

(function($) {
        $.fn.currencyFormat = function() {
            this.each( function( i ) {
                $(this).change( function( e ){
                    if( isNaN( parseFloat( this.value ) ) ) return;
                    this.value = parseFloat(this.value).toFixed(2);
                });
            });
            return this; 
        }
    })( jQuery );

   
    $( function() {
        $('.currency').currencyFormat();
    });  
	
	
function switchVar() {
    if($("#ct3").prop("checked"))
        $("#dam_desc").show();
     else
        $("#dam_desc").hide();
}

function switchClaim() {
    if($("#cc1").prop("checked"))
        $("#claimDetail").show();
     else
        $("#claimDetail").hide();
}

$(document).ready(function() {
    switchVar();
	switchClaim();
    $("input[name=claim_type]").change(switchVar);
	$("input[name=original_claim_check]").change(switchClaim);
	
	
	$(".numbersOnly").keypress(function (e) {
     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
       // $("#errmsg").html("Only Numeric digits").show().fadeOut("slow");
               return false;
    }
   });
   
   
   var valuecheck = $(".ownerCheck" ).val();
	 if(!(valuecheck == 'Owner')){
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
    if(number.length>1 && charCode == 46){
         return false;
    }
    //get the carat position
    var caratPos = getSelectionStart(el);
    var dotPos = el.value.indexOf(".");
    if( caratPos > dotPos && dotPos>-1 && (number[1].length > 1)){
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

function approve(){
		// seller_info($(this).find(":selected").val());
		
		var approved_amount = $('#approved_amount').val();
		var form_id  = <?php echo $reimbursement->id ;?>;
		var userid  = "<?php echo $userid;?>";
		var currentdate = new Date(); 
		var cdate= 	(currentdate.getMonth()+1)  + "/" 	
						+  currentdate.getDate() + "/"               
						+ currentdate.getFullYear()  						
		var ctime = currentdate.toLocaleString([], { hour: '2-digit', minute: '2-digit' });
		
		if(approved_amount == ' ') {
			alert("Please enter amount");
			return false;
		}
	
		  $.ajax({
			type:       "POST",			
			url:        "{{ url('/') }}/approved_amount",
			data: {approved_amount: approved_amount,form_id:form_id,userid:userid,cdate:cdate,ctime:ctime},
			success: function(data)
			{	
				alert("Approved Amount Updated");
				$('#approved_amount').attr('readonly','true');
				$('#disablebutton').attr('disabled','true');
				$('#disablebutton').css('background-color','grey');
			}
		});  
		
}
function editable(){
	
	$('#approved_amount').removeAttr('readonly');
	$('#disablebutton').removeAttr('disabled');
	$('#disablebutton').css('background-color','#000');
}


$(document).ready(function() {
	var approved_amount = $('#approved_amount').val();
	
	
	if(approved_amount != '') {
		$('#approved_amount').attr('readonly','true');
		$('#disablebutton').attr('disabled','true');
		$('#disablebutton').css('background-color','grey');
	}

}); 	
</script>

<style type="text/css">
 .dolor
 {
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
