<?php

namespace App\Http\Requests\PurchaseOrder;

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
            'po_number' => ['required','string'],
            'title' => ['required','string'],
            'contract_date' => ['string','nullable'],
            'buyer' => ['required','array'],
            'seller' => ['required','array'],
            'commodity_id' => ['required','numeric','exists:products,id'],
            'type_of_commodity' => ['required', 'string'],
            'quantity' => ['numeric','nullable'],
            'quantity_tolerance' => ['numeric','nullable'],
            'unit_price' => ['numeric','nullable'],
            'currency' => ['required','array'],
            'unit_measure' => ['required','array'],

            'port_loading' => ['required','array'],
            'port_loading.id' => ['numeric'],

            'incoterm' => ['required','string'],
            'packing' => ['required','string'],
            'payment_id' => ['required','numeric','exists:payments,id'],
            'payment_terms' => ['array','nullable'],
            'other_terms' => ['array','nullable'],

            'ETA' => ['array', 'nullable'],
            'ETA.*.date' => ['required_with:ETA','date'],
            'ETA.*.quantity' =>  ['required_with:ETA','numeric', 'min:1'],

            'loading' => ['numeric','nullable'],
            'loading_prefix' => ['string','nullable'],
            'loading_suffix' => ['string','nullable'],
            'contract_terms' => ['array','nullable'],
            'contract_value' => ['numeric','nullable'],
            'origin_country' => ['required','array'],
            'latest_date_shipment' => ['string','nullable'],
            'note' => ['array','nullable'],
            'attachments' => ['array','nullable'],
            'additional_conditions' => ['boolean'],

            'heading' => ['required','array'],
        ];
    }

    public function messages()
    {
        return [
            'ETA.*.date.required_with' => 'The date field is required.',
            'ETA.*.quantity.required_with' => 'The quantity field is required.',
            'ETA.*.quantity.numeric' => 'The quantity field must be a number.',

            'payment_id' => 'Payment field is required.',
        ];
    }
}
