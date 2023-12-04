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
            'quote_number' => ['string','nullable','max:255'],
            'rate_start_date' => ['required','date'],
            'rate_end_date' => ['required','date'],

            'transport_company' => ['string', 'nullable', 'max:255'],
            'site' => ['string','nullable','max:255'],
            'suburb' => ['string','nullable','max:255'],
            'equipment' => ['string','nullable','max:255'],
            'transport_rate' => ['numeric','nullable'],
            'wharf_fee' => ['numeric','nullable'],
            'fuel_surcharge' => [ 'numeric','nullable'],
            'energy_surcharge' => [ 'numeric','nullable'],
            'booking_fee' => [ 'numeric','nullable'],
            'container_chain_fee' => [ 'numeric','nullable'],
            'other_fee' => [ 'numeric','nullable'],
            'total_rate_before_au_gst' => ['numeric','nullable'],
            'total_rate_after_au_gst' => [ 'numeric','nullable'],

            'note' => ['array','nullable'],
            'note.other_note' => ['string', 'nullable', 'max:10000'],
            'note.id' => ['numeric','nullable'],
        ];
    }

    public function messages()
    {
        return [];
    }
}
