<?php

namespace App\Rules\Invoices;

use App\Models\Invoices\InvoiceProduct;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class ValidInvoiceProductQuantity implements ValidationRule
{
    private string $invoiceType;
    private Request $request;

    public function __construct(string $invoiceType)
    {
        $this->invoiceType = $invoiceType;
        $this->request = request();
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $index = explode('.', $attribute)[1];
        $invoiceKey = $this->invoiceType . '_id';
        $invoiceId = $this->request->input($invoiceKey);
        $product = $this->request->input('products')[$index];

        if ($invoiceId) {
            $invoiceProduct = InvoiceProduct::where($invoiceKey, $invoiceId)
                ->where('product_id', $product['product_id'])
                ->where('type_of_commodity_id', $product['type_of_commodity_id'])
                ->first();

            if ($invoiceProduct && $invoiceProduct->available_quantity < $product['quantity']) {
                $fail($this->message($invoiceProduct->available_quantity));
            }
        }
    }

    public function message(int $quantiy): string
    {
        return "Only $quantiy available for this $this->invoiceType ";
    }
}
