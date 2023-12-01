<?php

namespace App\Http\Requests\Shipment;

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
            'booking_number' => ['string', 'nullable'],
            'shipping_line_quote' => ['array','nullable'],
            'shipping_company' => ['required', 'array'],
            'container' => ['required', 'string'],
            'containers_number' => ['numeric', 'nullable'],
            'booking_status' => ['string', 'nullable'],
            'commodity' => ['required', 'string'],
            'type_of_commodity' => ['required', 'string'],
            'origin_place' => ['required', 'array'],
            'port_loading' => ['required', 'string'],
            'first_discharge_port' => ['required', 'string'],
            'port_destination' => ['required', 'string'],
            'empty_depot' => ['required', 'string'],
            'terminal' => ['array', 'nullable'],
            'vessel' => ['array', 'nullable'],
            'voyage_number' => ['string', 'nullable'],

            'si_cutoff' => ['string', 'nullable'],
            'vgm_cutoff' => ['string', 'nullable'],
            'fcl_cutoff' => ['string', 'nullable'],
            'estimated_departure_date' => ['string', 'nullable'],
            'cargo_cutoff' => ['string', 'nullable'],
            'ETA' => ['required', 'array'],
            //
            'shipper' => ['array', 'nullable'],
            'consignee' => ['array', 'nullable'],
            'notify_party' => ['array', 'nullable'],

            'hs_code' => ['string','nullable'],
            'quote_reference' => ['string','nullable'],
            'note' => ['string','nullable','max:10000'],
        ];
    }

    public function messages()
    {
        return [
            'shipping_line_quote.required' => 'The shipping line quote field is required please check the (loading port + destination port + shipping company + container ) with the shipping line quote that exists',
            'commodity.required' => 'The cargo commodity field is required.',
        ];
    }
}
