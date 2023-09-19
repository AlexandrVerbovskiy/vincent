<?php

namespace App\Http\Requests\LogisticQuotes\LandTransportQuote;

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
            'quote_number' => ['string', 'max:255'],
            'transport_company' => ['string', 'nullable', 'max:255'],
            'rate_start_date' => ['required','date'],
            'rate_end_date' => ['required','date'],

            'item' => ['array'],
            'item.item_number' => ['required', 'string','max:255'],
            'item.site' => ['string','nullable','max:255'],
            'item.suburb' => ['string','nullable','max:255'],
            'item.equipment' => ['string','nullable','max:255'],
            'item.transport_rate' => ['numeric','nullable'],
            'item.wharf_fee' => ['numeric','nullable'],
            'item.fuel_surcharge' => [ 'numeric','nullable'],
            'item.energy_surcharge' => [ 'numeric','nullable'],
            'item.booking_fee' => [ 'numeric','nullable'],
            'item.container_chain_fee' => [ 'numeric','nullable'],
            'item.other_fee' => [ 'numeric','nullable'],
            'item.total_rate_before_au_gst' => ['numeric','nullable'],
            'item.total_rate_after_au_gst' => [ 'numeric','nullable'],

            'item.note.text' => ['string', 'nullable', 'max:10000'],
            'item.note.id' => ['numeric','nullable'],
        ];
    }

    public function messages()
    {
        return [
            'item.item_number' => 'A item number is required',
        ];
    }
}
