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
            'title' => ['required', 'string'],
            'contract_number' => ['string', 'nullable'],
            'contract_date' => ['string', 'nullable'],
            'buyer' => ['required', 'array'],
            'seller' => ['required', 'array'],
            'commodity' => ['required', 'string'],
            'type_of_commodity' => ['required', 'string'],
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
            'payment' => ['required', 'string'],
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

            'seller_bank' => ['array'],
            'seller_bank.id' => ['numeric'],
            'seller_bank.title' => ['string'],
            'seller_bank.bank_name' => ['string'],
            'seller_bank.account_number' => ['string'],
            'seller_bank.swift_code' => ['string'],
            'seller_bank.address' => ['string'],

            'bl_instructions' => ['array'],
            'bl_instructions.id' => ['numeric', 'nullable'],
            'bl_instructions.hs_code' => ['string', 'nullable'],
            'bl_instructions.shipper' => ['array', 'nullable'],
            'bl_instructions.consignee' => ['array', 'nullable'],
            'bl_instructions.notify_party' => ['array', 'nullable'],
            'bl_instructions.description' => ['string', 'nullable'],

            'note' => ['array', 'nullable'],
            'note.id' => ['numeric', 'nullable'],
            'note.other_note' => ['string', 'nullable'],

            'additional_conditions' => ['boolean'],
            'documents' => ['array', 'nullable'],
            'attachments' => ['array', 'nullable'],
            'quality_photos' => ['array', 'nullable'],
        ];
    }
}
