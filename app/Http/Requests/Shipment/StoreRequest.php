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
            'shipping_line_quote_id' => ['required','numeric','exists:shipping_line_quotes,id'],
            'shipping_company_id' => ['required','exists:shipping_companies,id'],
            'container_id' => ['required','numeric','exists:containers,id'],
            'containers_number' => ['required','numeric'],
            'booking_status' => ['string','nullable'],
            'commodity_id' => ['required','numeric','exists:products,id'],
            'type_of_commodity_id' => ['required','numeric','exists:type_of_commodities,id'],
            'origin_place_id' => ['required','numeric','exists:countries,id'],

            'port_loading_id' => ['required','numeric','exists:ports,id'],
            'port_destination_id' => ['required','numeric','exists:ports,id'],
            'first_discharge_port_id' => ['required','numeric','exists:ports,id'],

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
            'consignee' => ['array'],
            'consignee.raw_data' => ['required_with:consignee.id','nullable', 'string', 'max:1000'],
            'consignee.id' => ['required_with:consignee.raw_data','nullable', 'integer', 'exists:parties,id'],

            'shipper' => ['array'],
            'shipper.raw_data' => ['required_with:shipper.id','nullable','nullable', 'string', 'max:1000'],
            'shipper.id' => ['required_with:shipper.raw_data','nullable', 'integer', 'exists:parties,id'],

            'notify_party' => ['array'],
            'notify_party.raw_data' => ['required_with:notify_party.id','nullable','nullable', 'string', 'max:1000'],
            'notify_party.id' => ['required_with:notify_party.raw_data','nullable', 'integer', 'exists:parties,id'],

            'hs_code' => ['string','nullable'],
            'quote_reference' => ['string','nullable'],
            'note' => ['string','nullable','max:10000'],

            'sale_order_id' => ['numeric','nullable','exists:sale_orders,id'],
        ];
    }

    public function messages()
    {
        return [
            'shipping_line_quote.required' => 'The shipping line quote field is required please check the ( Shipping Company + Container + Port Loading + Port Destination ) with the shipping line quote that exists',
            'ETA.required' => 'ETA field is required',
            'ETA.*.date' => 'ETA date field is required',
            'ETA.*.quantity' => 'ETA quantity field is required',

            'shipping_company_id.required' => 'The shipping company field is required.',
            'commodity_id.required' => 'The commodity field is required.',
            'container_id.required' => 'The container field is required.',

            'consignee.raw_data.max' => 'The consignee field must not be greater than 1000 characters.',
            'shipper.raw_data.max' => 'The shipper field must not be greater than 1000 characters.',
            'notify_party.raw_data.max' => 'The notify party field must not be greater than 1000 characters.',

            'consignee.id.required_with' => 'Please select the relation with model',
            'consignee.raw_data.required_with' => 'The export beneficiary data field is required when relation is present.',

            'shipper.id.required_with' => 'Please select the relation with model',
            'shipper.raw_data.required_with' => 'The shipper data field is required when relation is present.',

            'notify_party.id.required_with' => 'Please select the relation with model',
            'notify_party.raw_data.required_with' => 'The notify party data field is required when relation is present.',
        ];
    }
}
