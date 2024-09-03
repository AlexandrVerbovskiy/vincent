<?php

namespace App\Http\Requests\PurchaseOrder;

use App\Rules\Orders\ValidOrderProduct;
use App\Rules\Orders\ValidOrderProductQuantity;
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
            'po_number' => ['required', 'string'],
            'title' => ['required', 'string'],
            'contract_date' => ['string', 'nullable'],
            'buyer' => ['required', 'array'],
            'seller' => ['required', 'array'],

            'products' => ['array'],
            'products.*.id' => ['numeric', 'nullable'],
            'products.*.product_id' => [
                'required',
                'numeric',
                new ValidOrderProduct('sale_order'),
                'exists:products,id',
            ],
            'products.*.type_of_commodity_id' => ['required', 'numeric', 'exists:type_of_commodities,id'],
            'products.*.quantity' => [
                'required',
                'numeric',
                new ValidOrderProductQuantity('sale_order')
            ],

            'products.*.unit_price' => ['required', 'numeric', 'min:1'],

            'quantity_tolerance' => ['numeric', 'nullable'],
            'currency' => ['required', 'array'],
            'unit_measure' => ['required', 'array'],

            'port_loading' => ['required', 'array'],
            'port_loading.id' => ['numeric'],

            'incoterm_id' => ['required', 'numeric', 'exists:incoterms,id'],
            'packing_id' => ['required', 'numeric', 'exists:packings,id'],
            'payment_id' => ['required', 'numeric', 'exists:payments,id'],
            'payment_terms' => ['array', 'nullable'],
            'other_terms' => ['array', 'nullable'],

            'ETA' => ['array', 'nullable'],
            'ETA.*.date' => ['required_with:ETA', 'date'],
            'ETA.*.quantity' => ['required_with:ETA', 'numeric', 'min:1'],

            'loading' => ['numeric', 'nullable'],
            'loading_prefix' => ['string', 'nullable'],
            'loading_suffix' => ['string', 'nullable'],
            'contract_terms' => ['array', 'nullable'],
            'contract_value' => ['numeric', 'nullable'],
            'origin_country' => ['required', 'array'],
            'latest_date_shipment' => ['date', 'nullable'],
            'shipment_schedule' => ['date', 'nullable'],
            'note' => ['array', 'nullable'],
            'attachments' => ['array', 'nullable'],
            'additional_conditions' => ['boolean'],

            'document_heading_id' => ['required', 'numeric', 'exists:document_titles,id'],

            'sale_order_id' => ['nullable', 'numeric', 'exists:sale_orders,id'],
        ];
    }

    public function messages()
    {
        return [
            'ETA.*.date.required_with' => 'The date field is required.',
            'ETA.*.quantity.required_with' => 'The quantity field is required.',
            'ETA.*.quantity.numeric' => 'The quantity field must be a number.',

            'products.*.product_id.required' => 'The product field is required.',
            'products.*.type_of_commodity_id' => 'The type of commodity field is required.',
            'products.*.quantity.numeric' => 'The quantity field must be a number.',
            'products.*.quantity.required' => 'The quantity field is required.',
            'products.*.unit_price.required' => 'The unit price field is required.',
            'products.*.unit_price.numeric' => 'The quantity field must be a number.',
        ];
    }
}
