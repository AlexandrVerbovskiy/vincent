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
            'type_commodity' => ['required','string','max:255'],
            'product_code' => ['required','string'],
            'vendor_product_code' => ['string','nullable','max:255'],
            'suppliers' => ['string','nullable','max:255'],
            'hs_code' => ['string','nullable','max:255'],
            'weight_uom' => ['string','nullable','max:255'],
            'packing_uom' => ['string','nullable','max:255'],
            'product_description' => ['string','nullable','max:10000'],
            'vendor_product_description' => ['string','nullable','max:10000'],

            'prices' => ['numeric','nullable'],
            'unit_net_weight' => ['numeric','nullable'],
            'unit_gross_weight' => ['numeric','nullable'],

            'origin_country_id' => ['integer','nullable'],
            'purchasing_currency_id' => ['integer','nullable'],
            'selling_currency_id' => ['integer','nullable'],

            'attachment.*' => ['max:102400'],
        ];
    }
}
