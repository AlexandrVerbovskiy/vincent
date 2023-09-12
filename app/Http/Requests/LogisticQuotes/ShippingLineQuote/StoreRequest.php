<?php

namespace App\Http\Requests\LogisticQuotes\ShippingLineQuote;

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
            'shipping_line_code' => ['required','string','max:255'],
            'shipping_line_name' => ['required','string','max:255'],
            'email' => ['email','nullable','max:255'],
            'phone' => ['string','nullable'],
            'description' => ['string','nullable','max:10000'],

            'rate_information' => ['array'],
            'rate_information.shipping_line_code' => ['required','string'],
            'rate_information.shipping_line_name' => ['required','string'],
            'rate_information.rate_start_date' => ['date','nullable'],
            'rate_information.rate_end_date' => ['date','nullable'],
            'rate_information.quote_contract_reference' => ['string','nullable','max:255'],
            'rate_information.routing_party' => ['string','nullable','max:255'],
            'rate_information.origin_country' => ['string','nullable','max:255'],
            'rate_information.load_port_code' => ['string','nullable','max:255'],
            'rate_information.load_port_name' => ['string','nullable','max:255'],
            'rate_information.transshipment_port_code' => ['string','nullable','max:255'],
            'rate_information.transshipment_port_name' => ['string','nullable','max:255'],
            'rate_information.destination_port_code' => ['string','nullable','max:255'],
            'rate_information.destination_country' => ['string','nullable','max:255'],
            'rate_information.free_time_port_of_loading' => ['string','nullable','max:255'],
            'rate_information.commodity' => ['string','nullable','max:255'],
            'rate_information.container_size' => ['string','nullable','max:255'],
            'rate_information.container_type' => ['string','nullable','max:255'],
            'rate_information.rate_types' => ['string','nullable','max:255'],
            'rate_information.per_container_shipment' => ['string','nullable','max:255'],
            'rate_information.currency' => ['string','nullable','max:255'],
            'rate_information.amount' => ['numeric','nullable'],
        ];
    }

    public function messages()
    {
        return [

        ];
    }
}
