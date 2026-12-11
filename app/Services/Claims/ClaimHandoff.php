<?php

namespace App\Services\Claims;

use DateTimeImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ClaimHandoff
{
    public const CUSTOMER_STATUSES = [
        'Filed' => 'Approved Pending',
        'Processed' => 'Payment Pending',
        'Paid' => 'Paid',
    ];

    public const CUSTOMER_FIELDS = [
        'original_claim_check', 'address', 'city', 'state', 'zip_code',
        'email_address', 'telephone_number', 'receipts_attached', 'proof_purchase',
        'agreement', 'acknowledged', 'claim_status',
    ];

    public const CUSTOMER_ITEM_FIELDS = ['material', 'color', 'date_purchase', 'purchase_location', 'amount_paid'];

    public static function customerStatusRules(): array
    {
        return ['required', 'string', Rule::in(array_keys(self::CUSTOMER_STATUSES))];
    }

    public static function prepare(array $input): array
    {
        foreach (['today_date', 'claim_check_date'] as $field) {
            $input[$field] = self::normalizeStaffDate($input[$field] ?? null);
        }
        if (is_array($input['items'] ?? null)) {
            foreach ($input['items'] as $index => $item) {
                if (is_array($item) && array_key_exists('date_purchase', $item)) {
                    $input['items'][$index]['date_purchase'] = self::normalizeStaffDate($item['date_purchase']);
                }
            }
        }
        $fields = Validator::make($input, [
            'confirmed_email' => 'required|string|same:email_address',
            'email_address' => 'required|string|email:rfc|max:50',
            'zip_type' => 'nullable|in:0,1',
            'report_id' => 'nullable|required_if:zip_type,1|integer|min:1',
            'today_date' => 'required|date_format:m/d/Y',
            'claim_check' => 'required|string|max:50',
            'claim_check_date' => 'required|date_format:m/d/Y|before_or_equal:today',
            'special_claim_check' => 'nullable|string|max:50',
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'item' => 'required|in:0,1,2,3',
            'compensation' => 'nullable|in:0,1,2,3',
            'original_claim_check' => 'nullable|in:0,1',
            'claim_detail' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:2000',
            'city' => 'nullable|string|max:50',
            'state' => 'nullable|string|max:50',
            'zip_code' => 'nullable|string|max:50',
            'telephone_number' => 'nullable|string|max:15',
            'receipts_attached' => 'nullable|in:0,1',
            'proof_purchase' => self::amountRules('nullable', 0.01),
            'claim_type' => 'nullable|in:1,2,3',
            'damaged_desc' => 'nullable|string|max:255',
            'item_return' => 'nullable|in:0,1',
            'items' => 'required|array|min:1|max:'.(int) config('claim_form_links.max_items', 25),
            'items.*' => 'required|array:item_desc,material,color,date_purchase,purchase_location,amount_paid',
            'items.*.item_desc' => 'required|string|max:50',
            'items.*.material' => 'nullable|string|max:50',
            'items.*.color' => 'nullable|string|max:50',
            'items.*.date_purchase' => 'nullable|date_format:m/d/Y|before_or_equal:today',
            'items.*.purchase_location' => 'nullable|string|max:50',
            'items.*.amount_paid' => self::amountRules('nullable', 0),
        ], [
            'claim_check_date.date_format' => 'Enter a valid Claim Check Date.',
            'claim_check_date.before_or_equal' => 'Claim Check Date cannot be in the future.',
            'items.required' => 'Add at least one item description before sending the link.',
            'items.*.item_desc.required' => 'Enter an item description for item #:position.',
            'confirmed_email.same' => 'The email address changed. Confirm the recipient again.',
        ], ['item' => 'service type (Item was?)'])->validate();

        unset($fields['confirmed_email']);
        $fields['zip_type'] = (int) ($fields['zip_type'] ?? 0);
        $fields['report_id'] = $fields['zip_type'] === 1 ? (int) $fields['report_id'] : 0;
        $fields['claim_check_date'] = self::isoDate($fields['claim_check_date']);
        $fields['items'] = array_values($fields['items']);
        foreach ($fields['items'] as &$item) {
            $item['date_purchase'] = self::isoDate($item['date_purchase'] ?? null);
        }
        return $fields;
    }

    private static function normalizeStaffDate(mixed $value): mixed
    {
        if (!is_string($value)) {
            return $value;
        }
        $value = trim($value);
        if (preg_match('~\A(\d{1,2})/(\d{1,2})/(\d{4})\z~D', $value, $date)) {
            [, $month, $day, $year] = $date;
        } elseif (preg_match('~\A(\d{4})-(\d{2})-(\d{2})\z~D', $value, $date)) {
            [, $year, $month, $day] = $date;
        } else {
            return $value;
        }
        return checkdate((int) $month, (int) $day, (int) $year)
            ? sprintf('%02d/%02d/%04d', $month, $day, $year)
            : $value;
    }

    public static function customerSubmission(array $input, array $prefill): array
    {
        $rules = [
            'claim_status' => self::customerStatusRules(),
            'original_claim_check' => 'required|in:0,1',
            'address' => 'required|string|max:2000',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'zip_code' => 'required|string|max:50',
            'email_address' => 'required|string|email:rfc|max:50',
            'telephone_number' => 'required|string|max:15',
            'receipts_attached' => 'required|in:0,1',
            'proof_purchase' => self::amountRules('required', 0.01),
            'agreement' => 'accepted',
            'acknowledged' => 'accepted',
            'items' => 'required|array|size:'.count($prefill['items']),
        ];
        foreach ($prefill['items'] as $index => $item) {
            $row = 'items.'.$index;
            $rules[$row] = 'required|array';
            $rules[$row.'.material'] = 'required|string|max:50';
            $rules[$row.'.color'] = 'required|string|max:50';
            $rules[$row.'.date_purchase'] = 'required|date_format:Y-m-d|before_or_equal:today';
            $rules[$row.'.purchase_location'] = 'required|string|max:50';
            $rules[$row.'.amount_paid'] = self::amountRules('required', 0);
        }
        $validated = Validator::make($input, $rules, [
            'original_claim_check.required' => 'Select Yes or No for the original claim check.',
        ])->validate();
        $result = array_replace($prefill, Arr::only($validated, self::CUSTOMER_FIELDS));
        foreach ($prefill['items'] as $index => $item) {
            $result['items'][$index] = array_replace($item, Arr::only($validated['items'][$index], self::CUSTOMER_ITEM_FIELDS));
        }
        return $result;
    }

    private static function amountRules(string $presence, float $minimum): array
    {
        return [$presence, 'numeric', 'min:'.$minimum, 'max:9999999.99', 'regex:/\A\d+(?:\.\d{1,2})?\z/D'];
    }

    private static function isoDate(?string $date): ?string
    {
        return $date ? DateTimeImmutable::createFromFormat('!m/d/Y', $date)->format('Y-m-d') : null;
    }
}
