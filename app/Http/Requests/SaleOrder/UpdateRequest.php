<?php

namespace App\Http\Requests\SaleOrder;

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
            'clone_id' => ['numeric', 'nullable'],

            'title' => ['required', 'string'],
            'contract_number' => ['string', 'nullable'],
            'contract_date' => ['string', 'nullable'],
            'buyer' => ['required', 'array'],
            'seller' => ['required', 'array'],

            'sale_order_products' => ['array'],
            'sale_order_products.*.product_id' => ['required', 'numeric', 'exists:products,id'],
            'sale_order_products.*.type_of_commodity_id' => ['required', 'numeric', 'exists:type_of_commodities,id'],
            'sale_order_products.*.quantity' => ['required','numeric', 'min:1'],
            'sale_order_products.*.unit_price' => ['required','numeric', 'min:1'],

            'quantity' => ['numeric', 'nullable'],
            'quantity_tolerance' => ['numeric', 'nullable'],
            'container' => ['required', 'string'],
            'containers_quantity' => ['numeric', 'nullable'],
            'unit_price' => ['numeric', 'nullable'],
            'currency' => ['array', 'nullable'],
            'unit_measure' => ['required', 'array'],
            'contract_value' => ['numeric', 'nullable'],
            'port_destination' => ['required', 'array'],
            'port_loading' => ['required', 'array'],
            'incoterm' => ['required', 'string'],
            'packing' => ['required', 'string'],
            'payment_id' => ['required','numeric','exists:payments,id'],
            'payment_terms' => ['array', 'nullable'],
            'contract_terms' => ['array','nullable'],
            'other_terms' => ['array', 'nullable'],

            'ETA' => ['array', 'nullable'],
            'ETA.*.date' => [
                Rule::requiredIf(function () {
                    return request()->has('ETA') && !empty(request()->input('ETA'));
                }),
            ],
            'ETA.*.quantity' => [
                Rule::requiredIf(function () {
                    return request()->has('ETA') && !empty(request()->input('ETA'));
                }),
            ],

            'shipment_schedule' => ['string', 'nullable'],
            'shipment_schedule_prefix' => ['string','nullable'],
            'loading_requirement' => ['required', 'numeric'],
            'loading_prefix' => ['string', 'nullable'],
            'seller_bank_id' => ['nullable', 'integer', 'exists:banks,id'],
            'bl_instructions' => ['array'],
            'bl_instructions.id' => ['numeric', 'nullable'],
            'bl_instructions.hs_code' => ['string', 'nullable'],
            'bl_instructions.shipper' => ['array', 'nullable'],
            'bl_instructions.consignee' => ['array', 'nullable'],
            'bl_instructions.notify_party' => ['array', 'nullable'],
            'bl_instructions.description' => ['string', 'nullable'],
            'note' => ['array', 'nullable'],
            'additional_conditions' => ['boolean'],
            'documents' => ['array', 'nullable'],

            'quality_photos' => ['array', 'nullable'],
        ];
    }

    public function messages()
    {
        return [
            'sale_order_products.*.product_id' => 'The product field is required.',
            'sale_order_products.*.type_of_commodity_id' => 'The type of commodity field is required.',
            'sale_order_products.*.quantity.numeric' => 'The quantity field must be a number.',
            'sale_order_products.*.quantity.required' => 'The quantity field is required.',
            'sale_order_products.*.unit_price.required' => 'The unit price field is required.',
            'sale_order_products.*.unit_price.numeric' => 'The quantity field must be a number.',
        ];
    }
}
