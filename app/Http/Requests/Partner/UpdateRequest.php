<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'partner_code' => ['required', 'string','max:255'],
            'name' => ['required', 'string','max:255'],
            'city_id' => ['required', 'numeric'],
            'country_id' => ['required', 'numeric'],
            'street_names' => ['nullable', 'string'],
            'email' => ['email','nullable','max:255'],
            'phone' => ['string','nullable','max:255'],
            'fax' => ['string','nullable','max:255'],
            'other_information' => ['string','nullable','max:10000'],
            'sales_term' => ['string','nullable','max:255'],
            'post_code' => ['string','nullable','max:255'],
            'partner_types_id' => ['array','nullable'],

            'attachment.*' => ['max:102400'],

            'internal_note' => ['array','nullable'],
            'internal_note.id' => ['numeric', 'nullable'],
            'internal_note.other_note' => ['nullable', 'string', 'max:10000'],
            'internal_note.authority_number' => ['string', 'nullable', 'max:255'],
            'internal_note.taxation_number' => ['string', 'nullable', 'max:255'],
            'internal_note.company_number' => ['string', 'nullable', 'max:255'],
        ];
    }
}
