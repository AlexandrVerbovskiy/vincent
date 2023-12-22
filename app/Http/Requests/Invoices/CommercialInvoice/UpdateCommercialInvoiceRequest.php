<?php

namespace App\Http\Requests\Invoices\CommercialInvoice;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommercialInvoiceRequest extends FormRequest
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
//            'logo' => ['string'],
            'title' => ['required', 'string', 'max:255'],
            'invoice_number' => ['string', 'nullable', 'max:255'],
            'invoice_issue_date' => ['date'],
            'contract_number' => ['string', 'nullable', 'max:255'],

            'buyer' => ['array', 'nullable'],
            'exporter' => ['array', 'nullable'],
            'consignee' => ['array', 'nullable'],
            'notify_party' => ['array', 'nullable'],
            'shipping_company' => ['array', 'nullable'],
            'origin_country' => ['array', 'nullable'],
            'destination_country' => ['array', 'nullable'],
            // BILL OF LADING // ( none)
            'incoterm' => ['string', 'nullable','max:255'],
            'payment_terms' => ['array', 'nullable'],
            'vessel' => ['array', 'nullable'],
            'port_loading' => ['array', 'nullable'],
            'port_discharge' => ['array', 'nullable'],
            'port_destination' => ['array', 'nullable'],

            'insured_value' => ['numeric', 'nullable'],
            'mark' => ['string', 'nullable', 'max:255'],
            'number_of_packing' => ['numeric', 'nullable'],

            'unit_measure' => ['array', 'nullable'],

            'description_of_goods' => ['string', 'nullable', 'max:10000'],
            'net_cargo_weight' => ['numeric', 'nullable'],
            'unit_price' => ['numeric', 'nullable'],
            'total_value' => ['numeric', 'nullable'],
            'deposit_paid' => ['numeric', 'nullable'],
            'balance_due' => ['numeric', 'nullable'],

            'ETA' => ['array', 'nullable'],

            'bank' => ['array'],
            'bank.title' => ['required','string', 'max:255'],
            'bank.bank_name' => ['required','string', 'max:255'],
            'bank.account_number' => ['required','string', 'max:255'],
            'bank.swift_code' => ['required','string', 'max:255'],
            'bank.address' => ['required','string', 'max:255'],

            'additional_information' => ['string','nullable', 'max:10000'],
            'lc_number' => ['string', 'nullable'],
        ];
    }
}
