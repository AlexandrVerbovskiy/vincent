<?php

namespace App\Http\Requests\LogisticQuotes\ShippingLineQuote;

use Illuminate\Foundation\Http\FormRequest;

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
            'shipping_company' => ['array'],
            'shipping_company.id' => ['numeric','nullable'],
            'shipping_company.code' => ['required','string'],
            'shipping_company.name' => ['required','string'],
            'shipping_company.email' => ['email','nullable','max:255'],
            'shipping_company.phone' => ['string','nullable'],
            'shipping_company.description' => ['string','nullable','max:10000'],

            'rate_start_date' => ['date','nullable'],
            'rate_end_date' => ['date','nullable'],
            'quote_contract_reference' => ['string','nullable','max:255'],
            'routing_party' => ['string','nullable','max:255'],
            'origin_country' => ['string','nullable','max:255'],
            'load_port_code' => ['string','nullable','max:255'],
            'load_port_name' => ['string','nullable','max:255'],
            'transshipment_port_code' => ['string','nullable','max:255'],
            'transshipment_port_name' => ['string','nullable','max:255'],
            'destination_port_code' => ['string','nullable','max:255'],
            'destination_port_name' => ['string','nullable','max:255'],
            'destination_country' => ['string','nullable','max:255'],
            'free_time_port_of_loading' => ['string','nullable','max:255'],
            'commodity' => ['string','required','max:255'],
            'container_size' => ['string','nullable','max:255'],
            'container_type' => ['string','nullable','max:255'],
            'rate_types' => ['string','nullable','max:255'],
            'per_container_shipment' => ['string','nullable','max:255'],
            'currency' => ['string','nullable','max:255'],
            'amount' => ['numeric','nullable'],

            'charge_unit' => ['string','nullable'],

            'sea' => ['numeric','nullable'],
            'bunker' => ['numeric','nullable'],
            'othc' => ['numeric','nullable'],
            'carrier_security_fee' => ['numeric','nullable'],
            'ems_scc' => ['numeric','nullable'],
            'destination_land_freight' => ['numeric','nullable'],
            'document_fee' => ['numeric','nullable'],
            'destination_thc' => ['numeric','nullable'],
            'destination_doc_fee' => ['numeric','nullable'],
            'equipment_maintenance_fee' => ['numeric','nullable'],
            'cleaning_charge_destination' => ['numeric','nullable'],
            'customs_doc_fee_destination' => ['numeric','nullable'],
            'local_supplementary_charge_dest' => ['numeric','nullable'],
            'cargo_release_fee' => ['numeric','nullable'],
            'sealing_charge_destination' => ['numeric','nullable'],
            'destination_tax_import' => ['numeric','nullable'],
            'overall_freight_rate' => ['numeric','nullable'],
        ];
    }

    public function messages()
    {
        return [];
    }
}
