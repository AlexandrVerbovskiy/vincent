<?php

namespace App\Http\Requests\LogisticQuotes\landTransportQuote;

use Illuminate\Foundation\Http\FormRequest;

class ImportRequest extends FormRequest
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
            'file' => ['required'],
            'default_currency' => ['required','string'],
            'validity' => ['required', 'array'],
            'header_offset' => ['required', 'numeric'],

            'headers' => ['required', 'array'],
            'headers.transport_company' => ['required','string'],
            'headers.site' => ['string','nullable'],
            'headers.suburb' => ['string','nullable'],
            'headers.equipment' => ['string','nullable'],
            'headers.transport_rate' => ['string','nullable'],
            'headers.wharf_fee' => ['string','nullable'],
            'headers.fuel_surcharge' => ['string','nullable'],
            'headers.energy_surcharge' => ['string','nullable'],
            'headers.booking_fee' => ['string','nullable'],
            'headers.container_chain_fee' => ['string','nullable'],
            'headers.other_fee' => ['string','nullable'],
        ];
    }

    public function messages()
    {
        return [
            'headers.transport_company' => [
                'string' => 'The transport company must be string',
                'required' => 'The transport company field is required.',
            ],
        ];
    }
}
