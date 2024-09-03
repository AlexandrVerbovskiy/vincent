<?php

namespace App\Rules\Invoices;

use App\Models\Invoices\InvoiceProduct;
use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class ValidInvoiceProduct implements ValidationRule
{
    private Request $request;
    private string $invoiceType;

    public function __construct(string $invoiceType)
    {
        $this->invoiceType = $invoiceType;
        $this->request = request();
    }
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $index = explode('.', $attribute)[1];
        $invoiceKey = $this->invoiceType . '_id';
        $invoiceId = $this->request->input($invoiceKey);
        $product = $this->request->input('products')[$index];

        $invoiceProduct = InvoiceProduct::where($invoiceKey, $invoiceId)
            ->where('product_id', $product['product_id'])
            ->where('type_of_commodity_id', $product['type_of_commodity_id'])
            ->first();

        if (!$invoiceProduct) {
            $commodity = Product::find($product['product_id']);

            $fail($this->message($commodity->name));
        }

    }

    public function message(string $productName): string
    {
        return "The product $productName doesnt exists in the $this->invoiceType.";
    }
}
