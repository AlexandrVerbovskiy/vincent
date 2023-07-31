<?php

namespace App\Http\Requests\Party;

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
            'code' => ['required','string'],
            'name' => ['required','string'],
            'city_id' => ['required','numeric'],
            'country_id' => ['required','numeric'],
            'street_names' => ['required','string'],
            'email' => ['email'],
            'phone' => ['string'],
            'fax' => ['string'],
            'other_information' => ['string'],
            'sales_term' => ['string'],
            'internal_note' => ['string'],
            'party_types_id'=> ['array','required'],
        ];
    }
}
