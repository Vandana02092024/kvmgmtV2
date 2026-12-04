<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;
use Illuminate\Validation\Rule;

class LocationRequest extends Request
{
    protected function prepareForValidation(): void
    {
        // This legacy app does not globally convert empty form values to null.
        foreach (['startdate', 'rank', 'rate', 'entity_name', 'copy_settings_from'] as $field) {
            if (is_string($this->input($field)) && trim($this->input($field)) === '') {
                $this->merge([$field => null]);
            }
        }
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return !$this->filled('copy_settings_from') || in_array($this->user()?->role, ['Owner', 'Admin'], true);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'location_code' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'startdate' => 'nullable|date_format:Y-m-d',
            'rank' => 'nullable|integer',
            'rate' => 'nullable|numeric|min:0|max:99999999.99',
            'entity_name' => 'nullable|string|max:255',
            'copy_settings_from' => ['nullable', 'integer', Rule::exists('locations', 'id')->where('status', '1')],
        ];
    }
}
