<?php

namespace App\Http\Requests\Invoices\ProformaInvoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'export_beneficiary_id' => ['nullable', 'integer', 'exists:parties,id'],
            'phone' => ['nullable', 'string', 'max:255'],
            'fax' => ['nullable', 'string', 'max:255'],
            'export_declaration_number' => ['required', 'string', 'max:255',Rule::unique('proforma_invoices')->ignore($this->proformaInvoice->id)],

            'prefix_invoice_number' => ['required_with:invoice_number', 'nullable', 'string', 'max:255'],
            'invoice_number' => ['nullable', 'string', 'max:255'],
            'suffix_invoice_number' => ['required_with:invoice_number', 'nullable', 'string', 'max:255'],

            'import_permit_number' => ['nullable', 'string', 'max:255'],
            'invoice_issue_date' => ['nullable', 'date'],
            'contract_number' => ['nullable', 'string', 'max:255'],
            'agent_reference' => ['nullable', 'string', 'max:255'],
            'ss_co_bkg' => ['nullable', 'string', 'max:255'],
            'consignee_id' => ['nullable', 'integer', 'exists:parties,id'],
            'buyer_id' => ['nullable', 'integer', 'exists:parties,id'],
            'shipping_company_id' => ['nullable', 'integer', 'exists:shipping_companies,id'],
            'notify_party_id' => ['nullable', 'integer', 'exists:parties,id'],
            'vessel_id' => ['nullable', 'integer', 'exists:vessel_code_liners,id'],
            'port_loading_id' => ['nullable', 'integer', 'exists:ports,id'],
            'port_discharge_id' => ['nullable', 'integer', 'exists:ports,id'],
            'origin_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'destination_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'bl_mawb_number' => ['nullable', 'string', 'max:255'],
            'terms_delivery_payment' => ['nullable', 'string', 'max:255'],
            'final_destination_id' => ['nullable', 'integer', 'exists:ports,id'],
            'insured_value' => ['nullable', 'numeric'],
            'shipping_mark' => ['nullable', 'string', 'max:255'],
            'packages' => ['nullable', 'string', 'max:255'],
            'unit_measure_id' => ['nullable', 'integer', 'exists:unit_measures,id'],
            'commodity_id' => ['nullable', 'integer', 'exists:commodities,id'],

            'payment_id' => ['nullable', 'integer', 'exists:payments,id'],
            'deposit_term_id' => ['required_with:payment_id', 'nullable', 'integer', 'exists:payment_terms,id'],

            'unit_price' => ['nullable', 'numeric'],
            'total_weight' => ['nullable', 'numeric'],
            'gst' => ['nullable', 'numeric'],
            'bank_id' => ['nullable', 'integer', 'exists:banks,id']
        ];
    }

    public function messages(): array
    {
        return [
            'deposit_term_id.required_with' => 'The deposit term field is required when payment is present.',
        ];
    }
}
