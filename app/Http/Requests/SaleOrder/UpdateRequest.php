<?php

namespace App\Http\Requests\SaleOrder;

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
            'title' => ['required','string'],
            'contract_number' => ['string','nullable'],
            'buyer' => ['required','array'],
            'seller' => ['required','array'],
            'commodity' => ['required','string'],
            'quantity' => ['numeric','nullable'],
            'quantity_tolerance' => ['numeric','nullable'],
            'container' => ['string','nullable'],
            'unit_price' => ['numeric','nullable'],
            'currency' => ['array','nullable'],
            'unit_measure' => ['required','array'],
            'contract_value' => ['numeric','nullable'],
            'port_discharge' => ['string','nullable'],
            'port_destination' => ['string','nullable'],
            'incoterm' => ['string','nullable'],
            'packing' => ['string','nullable'],
            'payment' => ['string','nullable'],
            'payment_terms' => ['array','nullable'],
            'ETA' => ['required','array'],
            'shipment_schedule' => ['required','string'],
            'loading_requirement' => ['numeric','nullable'],
            'loading_prefix' => ['string','nullable'],
            'seller_bank' => ['array'],
            'seller_bank.id' => ['numeric'],
            'seller_bank.title' => ['string'],
            'seller_bank.bank_name' => ['string'],
            'seller_bank.account_number' => ['string'],
            'seller_bank.swift_code' => ['string'],
            'seller_bank.address' => ['string'],
            'bl_instructions' => ['array'],
            'bl_instructions.id' => ['numeric','nullable'],
            'bl_instructions.hs_code' => ['string','nullable'],
            'bl_instructions.shipper' => ['array','nullable'],
            'bl_instructions.consignee' => ['array','nullable'],
            'bl_instructions.notify_party' => ['array','nullable'],
            'bl_instructions.description' => ['string','nullable'],
            'note' => ['array','nullable'],
            'note.id' => ['numeric','nullable'],
            'additional_conditions' => ['boolean','nullable'],
            'documents' => ['array','nullable'],
            'contract_terms' => ['required','array']
        ];
    }

    public function messages()
    {
        return [
            'ETA' => 'Estimated time accomplishments field is required.',
        ];
    }
}
