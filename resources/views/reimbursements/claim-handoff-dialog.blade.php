<dialog id="claimHandoffDialog" aria-labelledby="claimHandoffTitle" style="width:min(440px,calc(100% - 32px));padding:24px;border:1px solid #dce5ef;border-radius:12px;color:#18314f">
    <h2 id="claimHandoffTitle">Send Link to Customer</h2>
    <p>An email will be sent to <strong id="claimHandoffRecipient" style="overflow-wrap:anywhere"></strong>. Do you want to proceed?</p>
    <div class="text-right">
        <button type="button" class="btn btn-default" id="cancelClaimHandoff" autofocus>Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmClaimHandoff">Send Link</button>
    </div>
</dialog>

<script>
(function () {
    const form = document.getElementById('staffClaimForm');
    const dialog = document.getElementById('claimHandoffDialog');
    const open = document.getElementById('openClaimHandoff');
    const confirm = document.getElementById('confirmClaimHandoff');
    const recipient = document.getElementById('claimHandoffRecipient');
    const errors = document.getElementById('claimHandoffErrors');
    const itemFields = ['item_desc', 'material', 'color', 'date_purchase', 'purchase_location', 'amount_paid'];
    const fields = [
        'today_date', 'claim_check', 'claim_check_date', 'special_claim_check', 'first_name', 'last_name', 'item',
        'zip_type', 'report_id',
        'compensation', 'original_claim_check', 'claim_detail', 'address', 'city', 'state', 'zip_code',
        'telephone_number', 'receipts_attached', 'proof_purchase', 'claim_type', 'damaged_desc', 'item_return'
    ];
    const emailField = form.elements.namedItem('email_address');
    const requiredFields = {
        today_date: 'Today’s Date',
        claim_check: 'Claim Check #',
        claim_check_date: 'Claim Check Date',
        first_name: 'First Name',
        last_name: 'Last Name',
        item: 'Item was?'
    };
    let pending = false;

    function showErrors(messages, invalidFields = {}) {
        const list = document.createElement('ul');
        messages.forEach(function (message) {
            const item = document.createElement('li');
            item.textContent = message;
            list.appendChild(item);
        });
        errors.replaceChildren(list);
        errors.hidden = false;
        let firstField;
        Object.keys(invalidFields).forEach(function (name) {
            const match = /^items\.(\d+)\.(\w+)$/.exec(name);
            const rows = itemRows();
            const input = match
                ? rows[Number(match[1])]?.querySelector('[name="' + match[2] + '[]"]')
                : name === 'items' ? form.querySelector('[name="item_desc[]"]') : form.elements.namedItem(name);
            const control = input instanceof RadioNodeList ? input[0] : input;
            if (control && !control.disabled) {
                control.setAttribute('aria-invalid', 'true');
                if (!firstField && !control.readOnly) firstField = control;
            }
        });
        (firstField || errors).focus();
    }

    function itemRows() {
        return Array.from(form.querySelectorAll('#search_table tbody tr')).filter(function (row) {
            return itemFields.some(field => row.querySelector('[name="' + field + '[]"]')?.value.trim());
        });
    }

    open.addEventListener('click', function () {
        errors.hidden = true;
        form.querySelectorAll('[aria-invalid="true"]').forEach(input => input.removeAttribute('aria-invalid'));
        const email = emailField.value.trim();
        const input = new FormData(form);
        const missing = {};
        if (!email || !emailField.validity.valid) {
            missing.email_address = 'Enter a valid Email Address before sending the link.';
        }
        for (const [name, label] of Object.entries(requiredFields)) {
            if (!String(input.get(name) ?? '').trim()) missing[name] = 'Complete ' + label + ' before sending the link.';
        }
        const rows = itemRows();
        if (!rows.length) missing.items = 'Add at least one item description before sending the link.';
        rows.forEach(function (row, index) {
            if (!row.querySelector('[name="item_desc[]"]').value.trim()) {
                missing['items.' + index + '.item_desc'] = 'Enter an item description for item #' + (index + 1) + '.';
            }
        });
        if (Object.keys(missing).length) {
            showErrors(Object.values(missing), missing);
            return;
        }
        recipient.textContent = email;
        dialog.showModal();
    });

    document.getElementById('cancelClaimHandoff').addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('cancel', function (event) { if (pending) event.preventDefault(); });

    confirm.addEventListener('click', async function () {
        if (pending) return;
        const formData = new FormData(form);
        const input = {};
        for (const field of fields) {
            input[field] = (formData.getAll(field).find(value => value.trim() !== '') || '').trim() || null;
        }
        input.email_address = emailField.value.trim();
        input.confirmed_email = recipient.textContent;
        input.form_location_id = @json((int) session('location_id'));
        input.items = itemRows().map(function (row) {
            return Object.fromEntries(itemFields.map(field => [field, row.querySelector('[name="' + field + '[]"]').value.trim() || null]));
        });

        pending = true;
        open.disabled = true;
        confirm.disabled = true;
        const cancel = document.getElementById('cancelClaimHandoff');
        cancel.disabled = true;
        confirm.textContent = 'Sending…';
        try {
            const response = await fetch(@json(route('claim-links.send-prefilled')), {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': formData.get('_token') },
                body: JSON.stringify(input)
            });
            const result = await response.json();
            if (response.ok && result.redirect) {
                window.location.assign(result.redirect);
                return;
            }
            dialog.close();
            showErrors(result.errors ? Object.values(result.errors).flat() : [result.message || 'The claim link could not be sent.'], result.errors);
        } catch {
            dialog.close();
            showErrors(['The send result could not be confirmed. Check with the recipient before retrying.']);
        }
        pending = false;
        open.disabled = false;
        confirm.disabled = false;
        cancel.disabled = false;
        confirm.textContent = 'Send Link';
    });
})();
</script>
