<?php

namespace App\Http\Requests\Shipment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
            'booking_number' => ['string','nullable'],
            'shipping_line_quote' => ['required','array'],
            'shipping_company' => ['required','array'],
            'container' => ['required','string'],
            'containers_number' => ['numeric','nullable'],
            'booking_status' => ['string','nullable'],
            'commodity_id' => ['required','numeric'],
            'type_of_commodity_id' => ['required','numeric','exists:type_of_commodities,id'],
            'origin_place' => ['required','array'],
            'port_loading' => ['required', 'array'],
            'first_discharge_port' => ['required', 'array'],
            'port_destination' => ['required', 'array'],
            'empty_depot' => ['required','string'],
            'terminal' => ['array','nullable'],
            'vessel_id' => ['numeric','nullable','exists:vessel_code_liners,id'],
            'voyage_number' => ['string','nullable'],

            'si_cutoff' => ['string','nullable'],
            'vgm_cutoff' => ['string','nullable'],
            'fcl_cutoff' => ['string','nullable'],
            'estimated_departure_date' => ['string','nullable'],
            'cargo_cutoff' => ['string','nullable'],

            'ETA' => ['required','array'],
            'ETA.*.date' => ['required','string'],
            'ETA.*.quantity' => ['required','numeric'],
            //
            'shipper_id' => ['numeric', 'nullable'],
            'consignee_id' => ['numeric', 'nullable'],
            'notify_party_id' => ['numeric', 'nullable'],

            'hs_code' => ['string','nullable'],
            'quote_reference' => ['string','nullable'],
            'note' => ['string','nullable','max:10000'],
        ];
    }

    public function messages()
    {
        return [
            'shipping_line_quote.required' => 'The shipping line quote field is required please check the ( Shipping Company + Container + Port Loading + Port Destination ) with the shipping line quote that exists',
            'commodity.required' => 'The cargo commodity field is required.',
            'ETA.required' => 'ETA field is required',
        ];
    }
}
