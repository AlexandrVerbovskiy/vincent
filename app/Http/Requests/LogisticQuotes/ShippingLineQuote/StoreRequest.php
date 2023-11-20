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
            'currency' => ['array','required'],

            //  rates

            'sea' => ['array', 'nullable'],
            'sea.value' => ['numeric', 'nullable'],
            'sea.charge_unit' => ['string', 'nullable'],

            'bunker' => ['array', 'nullable'],
            'bunker.value' => ['numeric', 'nullable'],
            'bunker.charge_unit' => ['string', 'nullable'],

            'othc' => ['array', 'nullable'],
            'othc.value' => ['numeric', 'nullable'],
            'othc.charge_unit' => ['string', 'nullable'],

            'carrier_security_fee' => ['array', 'nullable'],
            'carrier_security_fee.value' => ['numeric', 'nullable'],
            'carrier_security_fee.charge_unit' => ['string', 'nullable'],

            'ems_scc' => ['array', 'nullable'],
            'ems_scc.value' => ['numeric', 'nullable'],
            'ems_scc.charge_unit' => ['string', 'nullable'],

            'destination_land_freight' => ['array', 'nullable'],
            'destination_land_freight.value' => ['numeric', 'nullable'],
            'destination_land_freight.charge_unit' => ['string', 'nullable'],

            'document_fee' => ['array', 'nullable'],
            'document_fee.value' => ['numeric', 'nullable'],
            'document_fee.charge_unit' => ['string', 'nullable'],

            'destination_thc' => ['array', 'nullable'],
            'destination_thc.value' => ['numeric', 'nullable'],
            'destination_thc.charge_unit' => ['string', 'nullable'],

            'destination_doc_fee' => ['array', 'nullable'],
            'destination_doc_fee.value' => ['numeric', 'nullable'],
            'destination_doc_fee.charge_unit' => ['string', 'nullable'],

            'equipment_maintenance_fee' => ['array', 'nullable'],
            'equipment_maintenance_fee.value' => ['numeric', 'nullable'],
            'equipment_maintenance_fee.charge_unit' => ['string', 'nullable'],

            'cleaning_charge_destination' => ['array', 'nullable'],
            'cleaning_charge_destination.value' => ['numeric', 'nullable'],
            'cleaning_charge_destination.charge_unit' => ['string', 'nullable'],

            'customs_doc_fee_destination' => ['array', 'nullable'],
            'customs_doc_fee_destination.value' => ['numeric', 'nullable'],
            'customs_doc_fee_destination.charge_unit' => ['string', 'nullable'],

            'local_supplementary_charge_dest' => ['array', 'nullable'],
            'local_supplementary_charge_dest.value' => ['numeric', 'nullable'],
            'local_supplementary_charge_dest.charge_unit' => ['string', 'nullable'],

            'cargo_release_fee' => ['array', 'nullable'],
            'cargo_release_fee.value' => ['numeric', 'nullable'],
            'cargo_release_fee.charge_unit' => ['string', 'nullable'],

            'sealing_charge_destination' => ['array', 'nullable'],
            'sealing_charge_destination.value' => ['numeric', 'nullable'],
            'sealing_charge_destination.charge_unit' => ['string', 'nullable'],

            'tax_import' => ['array', 'nullable'],
            'tax_import.value' => ['numeric', 'nullable'],
            'tax_import.charge_unit' => ['string', 'nullable'],

            'overall_freight_rate' => ['numeric','nullable'],
        ];
    }

    public function messages()
    {
        return [];
    }
}
