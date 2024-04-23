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
            'commodity_id' => ['required','numeric','exists:commodities,id'],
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
            'ETA' => 'Estimated time accomplishments field is required.',
            'payment_id' => 'Payment field is required.',
        ];
    }
}
