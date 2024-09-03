<?php

namespace App\Http\Requests\Product;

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
            'name' => ['required','string','max:255'],
            'type_commodity_id' => ['nullable','int','exists:type_of_commodities,id'],
            'product_code' => ['required','string'],
            'vendor_product_code' => ['string','nullable','max:255'],
            'supplier_id' => ['nullable','int','exists:partners,id'],
            'hs_code' => ['string','nullable','max:255'],
            'unit_measure_id' => ['nullable','int','exists:unit_measures,id'],
            'weight_uom' => ['numeric','nullable'],
            'packing_uom' => ['string','nullable','max:255'],
            'product_description' => ['string','nullable','max:10000'],
            'vendor_product_description' => ['string','nullable','max:10000'],

            'price' => ['numeric','nullable'],
            'unit_net_weight' => ['numeric','nullable'],
            'unit_gross_weight' => ['numeric','nullable'],

            'origin_country_id' => ['required','int','exists:countries,id'],
            'purchasing_currency_id' => ['required','int','exists:currencies,id'],
            'selling_currency_id' => ['required','int','exists:currencies,id'],

            'attachment.*' => ['max:102400'],
        ];
    }

    public function messages()
    {
        return [
            'origin_country_id.required' => 'The country is required.',
            'purchasing_currency_id.required' => 'The currency is required.',
            'selling_currency_id.required' => 'The currency is required.',
        ];
    }
}
