<?php

namespace App\Http\Requests\Invoices\CommercialInvoice;

use App\Rules\Invoices\ValidInvoiceProduct;
use App\Rules\Invoices\ValidInvoiceProductQuantity;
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
            'phone' => ['nullable', 'string', 'max:255'],
            'fax' => ['nullable', 'string', 'max:255'],
            'export_declaration_number' => ['nullable', 'string', 'max:255',Rule::unique('commercial_invoices')->ignore($this->commercialInvoice->id)],

            'prefix_invoice_number' => ['required_with:invoice_number', 'nullable', 'string', 'max:255'],
            'invoice_number' => ['required', 'string', 'max:255', Rule::unique('commercial_invoices')->ignore($this->commercialInvoice->id)],


            'export_beneficiary' => ['array'],
            'export_beneficiary.raw_data' => ['required_with:export_beneficiary.id','nullable', 'string', 'max:1000'],
            'export_beneficiary.id' => ['required_with:export_beneficiary.raw_data','nullable', 'integer', 'exists:parties,id'],

            'consignee' => ['array'],
            'consignee.raw_data' => ['required_with:consignee.id','nullable', 'string', 'max:1000'],
            'consignee.id' => ['required_with:consignee.raw_data','nullable', 'integer', 'exists:parties,id'],

            'buyer' => ['array'],
            'buyer.raw_data' => ['required_with:buyer.id','nullable','nullable', 'string', 'max:1000'],
            'buyer.id' => ['required_with:buyer.raw_data','nullable', 'integer', 'exists:parties,id'],

            'notify_party' => ['array'],
            'notify_party.raw_data' => ['required_with:notify_party.id','nullable','nullable', 'string', 'max:1000'],
            'notify_party.id' => ['required_with:notify_party.raw_data','nullable', 'integer', 'exists:parties,id'],


            'packing_id' => ['required', 'numeric', 'exists:packings,id'],
            'incoterm_id' => ['required', 'numeric', 'exists:incoterms,id'],
            'import_permit_number' => ['nullable', 'string', 'max:255'],
            'invoice_issue_date' => ['nullable', 'date'],
            'contract_number' => ['nullable', 'string', 'max:255'],
            'agent_reference' => ['nullable', 'string', 'max:255'],
            'ss_co_bkg' => ['nullable', 'string', 'max:255'],
            'shipping_company_id' => ['nullable', 'integer', 'exists:shipping_companies,id'],
            'vessel_id' => ['nullable', 'integer', 'exists:vessel_code_liners,id'],
            'port_loading_id' => ['nullable', 'integer', 'exists:ports,id'],
            'port_discharge_id' => ['nullable', 'integer', 'exists:ports,id'],
            'origin_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'destination_country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'bl_mawb_number' => ['nullable', 'string', 'max:255'],
            'terms_delivery_payment' => ['nullable', 'string', 'max:255'],
            'final_destination_id' => ['nullable', 'integer', 'exists:ports,id'],
            'insured_percents' => ['nullable', 'numeric'],
            'insured_value' => ['nullable', 'numeric'],
            'invoice_value' => ['nullable', 'numeric'],
            'shipping_mark' => ['nullable', 'string', 'max:255'],
            'packages' => ['nullable', 'string', 'max:255'],
            'unit_measure_id' => ['nullable', 'integer', 'exists:unit_measures,id'],

            'products' => ['array'],
            'products.*.id' => ['numeric','nullable'],
            'products.*.product_id' => [
                'required',
                'numeric',
                new ValidInvoiceProduct('proforma_invoice'),
                'exists:products,id',
            ],
            'products.*.type_of_commodity_id' => ['required', 'numeric', 'exists:type_of_commodities,id'],
            'products.*.quantity' => [
                'required',
                'numeric',
                new ValidInvoiceProductQuantity('proforma_invoice')
            ],
            'products.*.unit_price' => ['required','numeric', 'min:1'],

            'payment_id' => ['nullable', 'integer', 'exists:payments,id'],
            'deposit_term_id' => ['required_with:payment_id','nullable', 'integer', 'exists:payment_terms,id'],

            'total_weight' => ['nullable', 'numeric'],
            'gst' => ['nullable', 'numeric'],
            'bank_id' => ['nullable', 'integer', 'exists:banks,id'],
            'eta' => ['nullable', 'date'],

            'sale_order_id' => ['nullable', 'integer', 'exists:sale_orders,id'],
            'shipment_id' => ['nullable', 'integer', 'exists:shipments,id'],
            'proforma_invoice_id' => ['nullable', 'integer', 'exists:proforma_invoices,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'deposit_term_id.required_with' => 'The deposit term field is required when payment is present.',

            'products.*.product_id' => 'The product field is required.',
            'products.*.type_of_commodity_id' => 'The type of commodity field is required.',
            'products.*.quantity.numeric' => 'The quantity field must be a number.',
            'products.*.quantity.required' => 'The quantity field is required.',
            'products.*.unit_price.required' => 'The unit price field is required.',
            'products.*.unit_price.numeric' => 'The quantity field must be a number.',

            'export_beneficiary.raw_data.max' => 'The export beneficiary field must not be greater than 1000 characters.',
            'consignee.raw_data.max' => 'The consignee field must not be greater than 1000 characters.',
            'buyer.raw_data.max' => 'The buyer field must not be greater than 1000 characters.',
            'notify_party.raw_data.max' => 'The notify party field must not be greater than 1000 characters.',

            'export_beneficiary.id.required_with' => 'Please select the relation with model.',
            'export_beneficiary.raw_data.required_with' => 'The export beneficiary data field is required when relation is present.',

            'consignee.id.required_with' => 'Please select the relation with model',
            'consignee.raw_data.required_with' => 'The export beneficiary data field is required when relation is present.',

            'buyer.id.required_with' => 'Please select the relation with model',
            'buyer.raw_data.required_with' => 'The export beneficiary data field is required when relation is present.',

            'notify_party.id.required_with' => 'Please select the relation with model',
            'notify_party.raw_data.required_with' => 'The notify party data field is required when relation is present.',
        ];
    }
}
