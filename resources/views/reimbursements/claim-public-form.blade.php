@extends('reimbursements.claim-public-layout')
@section('title', 'ZIPS REIMBURSEMENT FORM')
@section('content')
@php
    $prefill = $context['prefill'] ?? null;
    $handoff = $prefill !== null;
    $claimValue = static function ($field, $default = '') use ($prefill, $handoff) {
        $value = $prefill[$field] ?? $default;
        return !$handoff || in_array($field, \App\Services\Claims\ClaimHandoff::CUSTOMER_FIELDS, true)
            ? old($field, $value)
            : $value;
    };
@endphp
<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-heading kv-page-hero kv-claims-hero">
                    <h3 class="heading">
                        <span class="kv-claim-page-title">ZIPS REIMBURSEMENT FORM</span>
                        <small class="kv-public-claim-store">{{ $context['store']->location }}</small>
                    </h3>
                </div>
            </div>
        </div>
        @if($errors->any())<div class="errors" role="alert"><strong>Please review the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('claim-public.submit', ['token' => $token]) }}" id="publicClaimForm" class="kv-claim-card-form">
            @csrf
            <div class="row claim-equal-height">
                <div class="col-md-6 claim-column">
                    <div class="claim-card">
                        <div class="claim-card-heading"><h4>Claim and customer details</h4></div>
                        <div class="claim-card-body">
                            <div class="kv-claim-details-grid">
                                @include('reimbursements.claim-public-field', ['field'=>'today_date', 'label'=>'Today’s Date', 'value'=>$prefill['today_date'] ?? now()->format('m/d/Y'), 'readonly'=>true, 'locked'=>$handoff, 'required'=>$handoff])
                                @include('reimbursements.claim-public-field', ['field'=>'claim_check', 'label'=>'Claim Check #', 'locked'=>$handoff, 'required'=>$handoff])
                                @include('reimbursements.claim-public-field', ['field'=>'claim_check_date', 'label'=>'Claim Check Date', 'type'=>'date', 'locked'=>$handoff, 'required'=>$handoff])
                                @include('reimbursements.claim-public-field', ['field'=>'special_claim_check', 'label'=>'Special Claim Check # (if any)', 'locked'=>$handoff])
                                @include('reimbursements.claim-public-field', ['field'=>'first_name', 'label'=>'First Name', 'required'=>true, 'locked'=>$handoff])
                                @include('reimbursements.claim-public-field', ['field'=>'last_name', 'label'=>'Last Name', 'required'=>true, 'locked'=>$handoff])
                                <div class="kv-claim-grid-field form-group"><label for="customerEmail">Email Address <span aria-hidden="true">*</span></label><input type="email" id="customerEmail" class="form-control" name="email_address" value="{{ $handoff ? $claimValue('email_address') : $context['link']->email }}" @if(!$handoff)readonly aria-readonly="true" @endif maxlength="50" autocomplete="email" required></div>
                                @include('reimbursements.claim-public-field', ['field'=>'telephone_number', 'label'=>'Telephone Number', 'type'=>'tel', 'maxlength'=>15, 'required'=>true])
                                <div class="kv-claim-grid-field form-group"><label for="address">Address <span class="text-danger" aria-hidden="true">*</span></label><textarea class="form-control" id="address" name="address" rows="1" maxlength="2000" autocomplete="street-address" required>{{ $claimValue('address') }}</textarea></div>
                                @include('reimbursements.claim-public-field', ['field'=>'city', 'label'=>'City', 'required'=>true])
                                <div class="kv-claim-grid-field form-group"><label for="state">State <span aria-hidden="true">*</span></label><select name="state" id="state" class="form-control" required><option value="">Select State</option>
                                    @foreach(explode('|', 'Alabama|Alaska|Arizona|Arkansas|California|Colorado|Connecticut|Delaware|District of Columbia|Florida|Georgia|Hawaii|Idaho|Illinois|Indiana|Iowa|Kansas|Kentucky|Louisiana|Maine|Maryland|Massachusetts|Michigan|Minnesota|Mississippi|Missouri|Montana|Nebraska|Nevada|New Hampshire|New Jersey|New Mexico|New York|North Carolina|North Dakota|Ohio|Oklahoma|Oregon|Pennsylvania|Rhode Island|South Carolina|South Dakota|Tennessee|Texas|Utah|Vermont|Virginia|Washington|West Virginia|Wisconsin|Wyoming') as $state)<option value="{{ $state }}" @selected($claimValue('state') === $state)>{{ $state }}</option>@endforeach
                                </select></div>
                                @include('reimbursements.claim-public-field', ['field'=>'zip_code', 'label'=>'Zip Code', 'required'=>true])
                                @include('reimbursements.claim-public-choice', ['field'=>'original_claim_check', 'label'=>'Do you have your original Claim check?', 'options'=>['1'=>'Yes', '0'=>'No'], 'required'=>true])
                                @include('reimbursements.claim-public-choice', ['field'=>'item', 'label'=>'Item was?', 'options'=>['1'=>'Dry Cleaned', '0'=>'Laundered', '2'=>'Alterations', '3'=>'Household'], 'locked'=>$handoff])
                                @include('reimbursements.claim-public-choice', ['field'=>'compensation', 'label'=>'Compensation', 'options'=>['1'=>'Store Credit', '0'=>'Check', '2'=>'Split', '3'=>'Cash'], 'locked'=>$handoff, 'required'=>!$handoff])
                                <div class="kv-claim-grid-field form-group">
                                    <label for="claim_status">Claim Status <span aria-hidden="true">*</span></label>
                                    <select id="claim_status" name="claim_status" class="form-control" required>
                                        <option value="">Select claim status</option>
                                        @foreach(array_keys(\App\Services\Claims\ClaimHandoff::CUSTOMER_STATUSES) as $claimStatus)
                                            <option value="{{ $claimStatus }}" @selected(old('claim_status') === $claimStatus)>{{ $claimStatus }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if(!$handoff || !empty($prefill['claim_detail']))
                                    <div class="kv-claim-grid-field kv-claim-grid-wide form-group" id="claimDetail" @if(!$handoff) hidden @endif><label for="claim_detail">Original Claim Check #</label><input class="form-control" id="claim_detail" name="claim_detail" maxlength="255" value="{{ $claimValue('claim_detail') }}" @disabled($handoff)></div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 claim-right-column">
                    <div class="claim-card claim-items-card">
                        <div class="claim-card-heading claim-items-heading">
                            <h4>DESCRIBE ITEM(S):</h4>
                            <div class="claim-items-tools">
                                <div class="claim-items-total">
                                    <label for="claimTotal">Total</label>
                                    <span>$</span><output id="claimTotal" class="form-control" aria-live="polite">0.00</output>
                                </div>
                                @unless($handoff)
                                    <button type="button" class="btn btn-sm btn-danger add-btn add_decription" id="addClaimItem">+ Add More</button>
                                @endunless
                            </div>
                        </div>
                        <div class="claim-card-body">
                            @php
                                $items = old('items', [[]]);
                                $items = is_array($items) && $items ? $items : [[]];
                                if ($handoff) {
                                    $oldItems = old('items', []);
                                    $items = [];
                                    foreach ($prefill['items'] as $index => $item) {
                                        $items[$index] = array_replace($item, \Illuminate\Support\Arr::only((array) ($oldItems[$index] ?? []), \App\Services\Claims\ClaimHandoff::CUSTOMER_ITEM_FIELDS));
                                    }
                                } else {
                                    $items = array_slice(array_values($items), 0, (int) config('claim_form_links.max_items', 25));
                                }
                            @endphp
                            <div class="claim-items-scroll"><table class="table table-striped kv-claim-items-table" id="search_table"><thead><tr><th>ITEM DESCRIPTION *</th><th>MATERIAL{{ $handoff ? ' *' : '' }}</th><th>COLOR{{ $handoff ? ' *' : '' }}</th><th>DATE PURCHASED{{ $handoff ? ' *' : '' }}</th><th>PURCHASE LOCATION{{ $handoff ? ' *' : '' }}</th><th>AMOUNT PAID *</th>@unless($handoff)<th>ACTION</th>@endunless</tr></thead><tbody id="claimItems">@foreach($items as $index => $values)@include('reimbursements.claim-public-item', ['index'=>$index, 'values'=>is_array($values) ? $values : []])@endforeach</tbody></table></div>
                            <p id="itemLimitMessage" aria-live="polite"></p>
                        </div>
                    </div>
                    <div class="claim-card">
                        <div class="claim-card-heading"><h4>Claim total and proof of purchase</h4></div>
                        <div class="claim-card-body">
                            <div class="claim-terms-box">
                                <p><b>PROOF OF PURCHASE (one of the following):</b> 1) Original or duplicate receipt from store, 2) Itemized credit card receipt, or 3) Monthly statement from store where purchased.</p>
                                <p>Customer is responsible to ensure this form is filled out completely and legibly. Store Credit will be added to Customer account or check is mailed to the home address listed above within ten (10) business days of final resolution. Copies of this document are not provided.</p>
                            </div>
                            <div class="claim-terms-box"><p>After allowing for depreciation from age and wear, I would be willing to accept $ <input type="number" aria-label="Proposed settlement amount ($)" id="proof_purchase" name="proof_purchase" class="kv-claim-proof-amount" inputmode="decimal" min="0.01" max="9999999.99" step="0.01" value="{{ $claimValue('proof_purchase') }}" required> <span aria-hidden="true">*</span> as full settlement of this claim. I acknowledge that this listed amount is an offer made by me to be considered by ZIPS. Please note that once the claim is resolved, the item(s), for which you received compensation will remain in our possession.</p></div>
                            @if($handoff)
                                <div class="form-group"><label class="claim-acknowledgment"><input type="checkbox" name="agreement" value="1" required @checked($claimValue('agreement'))>I agree to the claim terms above. <span aria-hidden="true">*</span></label></div>
                            @endif
                            <div class="form-group"><label class="claim-acknowledgment"><input type="checkbox" name="acknowledged" value="1" required @checked($claimValue('acknowledged'))>The statements I made above are true and correct. <span aria-hidden="true">*</span></label></div>
                        </div>
                        <div class="claim-approval button-amount-box">
                            <label for="approved_amount">Approved Amount <span aria-hidden="true">*</span></label>
                            <span>$</span>
                            <input id="approved_amount" class="form-control" placeholder="After submission" disabled>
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
                                @include('reimbursements.claim-public-field', ['field'=>'store', 'label'=>'Store #', 'value'=>$context['store']->location, 'locked'=>true])
                                <div class="kv-claim-grid-field form-group"><label for="publicStoreManager">Store Owner/Manager:</label><input id="publicStoreManager" class="form-control" disabled></div>
                                @include('reimbursements.claim-public-choice', ['field'=>'receipts_attached', 'label'=>'Receipts Attached', 'options'=>['1'=>'Yes', '0'=>'No']])
                                @include('reimbursements.claim-public-choice', ['field'=>'claim_type', 'label'=>'Claim Type', 'options'=>['1'=>'Missing Item', '2'=>'Missing Order', '3'=>'Damaged Item'], 'required'=>!$handoff, 'locked'=>$handoff])
                                @include('reimbursements.claim-public-choice', ['field'=>'item_return', 'label'=>'Item Returned to Customer', 'options'=>['1'=>'Yes', '0'=>'No'], 'required'=>false, 'locked'=>true])
                            </div>
                            <div class="kv-claim-office-bottom">
                                <div class="kv-claim-grid-field form-group"><label for="damaged_desc">Comments/Damage Description:</label><textarea class="form-control animated" id="damaged_desc" name="damaged_desc" rows="1" maxlength="255" @disabled($handoff)>{{ $claimValue('damaged_desc') }}</textarea></div>
                                <div class="kv-claim-grid-field form-group"><label for="publicResolution">Resolution:</label><select id="publicResolution" class="form-control" disabled><option>Select</option></select></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p class="claim-store-note">Please provide any receipts to the store separately. Submission sends your claim to {{ $context['store']->location }} for review.</p>
            <div class="text-center"><button type="submit" class="v-btn v-btn-primary add-btn" id="claimSubmitButton">Submit Claim</button></div>
        </form>
    </div>
</section>
@unless($handoff)<template id="claimItemTemplate">@include('reimbursements.claim-public-item', ['index'=>'__INDEX__', 'values'=>[]])</template>@endunless
<script nonce="{{ $nonce }}">
(function(){
    const items=document.getElementById('claimItems'),add=document.getElementById('addClaimItem'),max={{ (int) config('claim_form_links.max_items',25) }};
    let nextIndex={{ count($items) }};
    function refresh(){
        const rows=items.querySelectorAll('[data-claim-item]');let cents=0;
        rows.forEach(function(row){const remove=row.querySelector('[data-remove-item]');if(remove)remove.disabled=rows.length===1;const value=Number(row.querySelector('[data-item-amount]').value);if(Number.isFinite(value)&&value>=0)cents+=Math.round(value*100);});
        document.getElementById('claimTotal').value=(cents/100).toFixed(2);
        if(add){add.disabled=rows.length>=max;document.getElementById('itemLimitMessage').textContent=rows.length>=max?'Maximum '+max+' items per claim.':'';}
    }
    if(add)add.addEventListener('click',function(){if(items.querySelectorAll('[data-claim-item]').length>=max)return;items.insertAdjacentHTML('beforeend',document.getElementById('claimItemTemplate').innerHTML.replace(/__INDEX__/g,String(nextIndex++)));refresh();});
    items.addEventListener('click',function(event){const button=event.target.closest('[data-remove-item]');if(button&&items.querySelectorAll('[data-claim-item]').length>1){button.closest('[data-claim-item]').remove();refresh();}});
    items.addEventListener('input',refresh);refresh();
    const hasOriginal=document.querySelectorAll('input[name=original_claim_check]'),number=document.getElementById('claim_detail');
    function originalChanged(){const selected=document.querySelector('input[name=original_claim_check]:checked');number.required=!!selected&&selected.value==='1';document.getElementById('claimDetail').hidden=!number.required;}
    if(number&&!number.disabled){hasOriginal.forEach(function(radio){radio.addEventListener('change',originalChanged);});originalChanged();}
    document.getElementById('publicClaimForm').addEventListener('submit',function(){document.getElementById('claimSubmitButton').disabled=true;document.getElementById('claimSubmitButton').textContent='Submitting…';});
})();
</script>
@endsection

