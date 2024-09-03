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
            'shipping_company.code' => ['required','string','max:255'],
            'shipping_company.name' => ['required','string','max:255'],
            'shipping_company.email' => ['email','nullable','max:255'],
            'shipping_company.phone' => ['string','nullable','max:255'],
            'shipping_company.description' => ['string','nullable','max:10000'],

            'rate_start_date' => ['date','nullable'],
            'rate_end_date' => ['date','nullable'],
            'quote_contract_reference' => ['string','nullable','max:255'],
            'routing_party' => ['string','nullable','max:255'],
            'origin_country_id' => ['numeric','nullable','exists:countries,id'],

            'load_port' => ['required', 'array'],
            'transshipment_port' => ['required', 'array'],
            'destination_port' => ['required', 'array'],

            'destination_country' => ['string','nullable','max:255'],
            'free_time_port_of_loading' => ['string','nullable','max:255'],
            'commodity_type_id' => ['required','numeric'],
            'container_id' => ['nullable','numeric','exists:containers,id'],
            'rate_types' => ['string','nullable','max:255'],
            'currency' => ['array','required'],

            //  rates
            'rate' => ['array'],

            'rate.sea' => ['array', 'nullable'],
            'rate.sea.value' => ['numeric', 'nullable'],
            'rate.sea.charge_unit' => ['string', 'nullable'],

            'rate.bunker' => ['array', 'nullable'],
            'rate.bunker.value' => ['numeric', 'nullable'],
            'rate.bunker.charge_unit' => ['string', 'nullable'],

            'rate.othc' => ['array', 'nullable'],
            'rate.othc.value' => ['numeric', 'nullable'],
            'rate.othc.charge_unit' => ['string', 'nullable'],

            'rate.carrier_security_fee' => ['array', 'nullable'],
            'rate.carrier_security_fee.value' => ['numeric', 'nullable'],
            'rate.carrier_security_fee.charge_unit' => ['string', 'nullable'],

            'rate.ems_scc' => ['array', 'nullable'],
            'rate.ems_scc.value' => ['numeric', 'nullable'],
            'rate.ems_scc.charge_unit' => ['string', 'nullable'],

            'rate.destination_land_freight' => ['array', 'nullable'],
            'rate.destination_land_freight.value' => ['numeric', 'nullable'],
            'rate.destination_land_freight.charge_unit' => ['string', 'nullable'],

            'rate.document_fee' => ['array', 'nullable'],
            'rate.document_fee.value' => ['numeric', 'nullable'],
            'rate.document_fee.charge_unit' => ['string', 'nullable'],

            'rate.destination_thc' => ['array', 'nullable'],
            'rate.destination_thc.value' => ['numeric', 'nullable'],
            'rate.destination_thc.charge_unit' => ['string', 'nullable'],

            'rate.destination_doc_fee' => ['array', 'nullable'],
            'rate.destination_doc_fee.value' => ['numeric', 'nullable'],
            'rate.destination_doc_fee.charge_unit' => ['string', 'nullable'],

            'rate.equipment_maintenance_fee' => ['array', 'nullable'],
            'rate.equipment_maintenance_fee.value' => ['numeric', 'nullable'],
            'rate.equipment_maintenance_fee.charge_unit' => ['string', 'nullable'],

            'rate.cleaning_charge_destination' => ['array', 'nullable'],
            'rate.cleaning_charge_destination.value' => ['numeric', 'nullable'],
            'rate.cleaning_charge_destination.charge_unit' => ['string', 'nullable'],

            'rate.customs_doc_fee_destination' => ['array', 'nullable'],
            'rate.customs_doc_fee_destination.value' => ['numeric', 'nullable'],
            'rate.customs_doc_fee_destination.charge_unit' => ['string', 'nullable'],

            'rate.local_supplementary_charge_dest' => ['array', 'nullable'],
            'rate.local_supplementary_charge_dest.value' => ['numeric', 'nullable'],
            'rate.local_supplementary_charge_dest.charge_unit' => ['string', 'nullable'],

            'rate.cargo_release_fee' => ['array', 'nullable'],
            'rate.cargo_release_fee.value' => ['numeric', 'nullable'],
            'rate.cargo_release_fee.charge_unit' => ['string', 'nullable'],

            'rate.sealing_charge_destination' => ['array', 'nullable'],
            'rate.sealing_charge_destination.value' => ['numeric', 'nullable'],
            'rate.sealing_charge_destination.charge_unit' => ['string', 'nullable'],

            'rate.tax_import' => ['array', 'nullable'],
            'rate.tax_import.value' => ['numeric', 'nullable'],
            'rate.tax_import.charge_unit' => ['string', 'nullable'],

            'overall_freight_rate' => ['numeric','nullable'],
            'overall_freight_selected_rate' => ['array','nullable'],
        ];
    }

    public function messages()
    {
        return [
            'shipping_company.code.required' => 'The shipping line code field is required.',
            'shipping_company.name.required' => 'The shipping line name field is required.',
        ];
    }
}
