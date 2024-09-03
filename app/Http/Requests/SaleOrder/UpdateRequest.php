<?php

namespace App\Http\Requests\SaleOrder;

use App\Rules\Orders\ValidOrderProduct;
use App\Rules\Orders\ValidOrderProductQuantity;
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
            'clone_id' => ['numeric', 'nullable'],

            'title' => ['required', 'string'],
            'contract_number' => ['string', 'nullable'],
            'contract_date' => ['string', 'nullable'],
            'buyer' => ['required', 'array'],
            'seller' => ['required', 'array'],

            'products' => ['array'],
            'products.*.id' => ['numeric','nullable'],
            'products.*.product_id' => [
                'required',
                'numeric',
                new ValidOrderProduct('purchase_order'),
                'exists:products,id',
            ],
            'products.*.type_of_commodity_id' => ['required', 'numeric', 'exists:type_of_commodities,id'],
            'products.*.quantity' => [
                'required',
                'numeric',
                new ValidOrderProductQuantity('purchase_order')
            ],
            'products.*.unit_price' => ['required','numeric', 'min:1'],

            'quantity' => ['numeric', 'nullable'],
            'quantity_tolerance' => ['numeric', 'nullable'],
            'container_id' => ['required', 'numeric', 'exists:containers,id'],
            'containers_quantity' => ['numeric', 'nullable'],
            'unit_price' => ['numeric', 'nullable'],
            'currency' => ['array', 'nullable'],
            'unit_measure' => ['required', 'array'],
            'contract_value' => ['numeric', 'nullable'],
            'port_destination' => ['required', 'array'],
            'port_loading' => ['required', 'array'],
            'incoterm_id' => ['required', 'numeric', 'exists:incoterms,id'],
            'packing_id' => ['required', 'numeric', 'exists:packings,id'],
            'payment_id' => ['required','numeric','exists:payments,id'],
            'payment_terms' => ['array', 'nullable'],
            'contract_terms' => ['array','nullable'],
            'other_terms' => ['array', 'nullable'],

            'ETA' => ['array', 'nullable'],
            'ETA.*.date' => ['required_with:ETA','date'],
            'ETA.*.quantity' =>  ['required_with:ETA','numeric', 'min:1'],

            'shipment_schedule' => ['string', 'nullable'],
            'shipment_schedule_prefix' => ['string','nullable'],
            'loading_requirement' => ['required', 'numeric'],
            'loading_prefix' => ['string', 'nullable'],
            'seller_bank_id' => ['nullable', 'integer', 'exists:banks,id'],
            'bl_instructions' => ['array'],
            'bl_instructions.id' => ['numeric', 'nullable'],
            'bl_instructions.hs_code' => ['string', 'nullable'],
            'bl_instructions.shipper_id' => ['numeric', 'nullable'],
            'bl_instructions.consignee_id' => ['numeric', 'nullable'],
            'bl_instructions.notify_party_id' => ['numeric', 'nullable'],
            'bl_instructions.description' => ['string', 'nullable'],
            'note' => ['array', 'nullable'],
            'additional_conditions' => ['boolean'],
            'documents' => ['array', 'nullable'],

            'quality_photos' => ['array', 'nullable'],
            'purchase_order_id' => ['nullable', 'integer', 'exists:purchase_orders,id'],
            'shipment_id' => ['nullable', 'integer', 'exists:shipments,id'],
        ];
    }

    public function messages()
    {
        return [
            'ETA.*.date.required_with' => 'The date field is required.',
            'ETA.*.quantity.required_with' => 'The quantity field is required.',
            'ETA.*.quantity.numeric' => 'The quantity field must be a number.',

            'products.*.product_id' => 'The product field is required.',
            'products.*.type_of_commodity_id' => 'The type of commodity field is required.',
            'products.*.quantity.numeric' => 'The quantity field must be a number.',
            'products.*.quantity.required' => 'The quantity field is required.',
            'products.*.unit_price.required' => 'The unit price field is required.',
            'products.*.unit_price.numeric' => 'The quantity field must be a number.',
        ];
    }
}
