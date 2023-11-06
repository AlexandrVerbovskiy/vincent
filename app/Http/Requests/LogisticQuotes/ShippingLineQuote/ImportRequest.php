<?php

namespace App\Http\Requests\LogisticQuotes\ShippingLineQuote;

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
            'default_currency' => ['required', 'string'],
            'validity' => ['required', 'array'],
            'header_offset' => ['required', 'numeric'],

            'headers' => ['required', 'array'],
            'headers.shipping_company' => ['required', 'string'],

            'headers.routing_party' => ['string', 'nullable'],
            'headers.origin_country' => ['string', 'nullable'],
            'headers.load_port_code' => ['string', 'nullable'],
            'headers.load_port_name' => ['string', 'nullable'],
            'headers.transshipment_port_code' => ['string', 'nullable'],
            'headers.transshipment_port_name' => ['string', 'nullable'],
            'headers.destination_port_code' => ['string', 'nullable'],
            'headers.destination_port_name' => ['string', 'nullable'],
            'headers.destination_country' => ['string', 'nullable'],
            'headers.free_time_port_of_loading' => ['string', 'nullable'],
            'headers.commodity' => ['required','string'],
            'headers.container_size' => ['string', 'nullable'],
            'headers.container_type' => ['string', 'nullable'],
            'headers.rate_types' => ['string', 'nullable'],
            'headers.per_container_shipment' => ['string', 'nullable'],
            'headers.currency' => ['string', 'nullable'],
            'headers.amount' => ['string', 'nullable'],

            'headers.charge_unit' => ['string','nullable'],
            'headers.sea' => ['string','nullable'],
            'headers.bunker' => ['string','nullable'],
            'headers.othc' => ['string','nullable'],
            'headers.carrier_security_fee' => ['string','nullable'],
            'headers.ems_scc' => ['string','nullable'],
            'headers.destination_land_freight' => ['string','nullable'],
            'headers.document_fee' => ['string','nullable'],
            'headers.destination_thc' => ['string','nullable'],
            'headers.destination_doc_fee' => ['string','nullable'],
            'headers.equipment_maintenance_fee' => ['string','nullable'],
            'headers.cleaning_charge_destination' => ['string','nullable'],
            'headers.customs_doc_fee_destination' => ['string','nullable'],
            'headers.local_supplementary_charge_dest' => ['string','nullable'],
            'headers.cargo_release_fee' => ['string','nullable'],
            'headers.sealing_charge_destination' => ['string','nullable'],
            'headers.destination_tax_import' => ['string','nullable'],
            'headers.overall_freight_rate' => ['string','nullable'],
        ];
    }

    public function messages()
    {
        return [
            'headers.shipping_company' => [
                'string' => 'The shipping company must be string',
                'required' => 'The shipping company field is required.',
            ],
             'headers.commodity' => [
                'string' => 'The commodity must be string',
                'required' => 'The commodity field is required.',
            ],

        ];
    }
}
