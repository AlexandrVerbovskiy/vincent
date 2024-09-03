<?php

namespace App\Rules\Orders;

use App\Models\Orders\OrderProduct;
use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class ValidOrderProduct implements ValidationRule
{
    private Request $request;

    public function __construct(string $orderType)
    {
        $this->orderType = $orderType;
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
        $orderKey = $this->orderType . '_id';
        $orderId = $this->request->input($orderKey);
        $product = $this->request->input('products')[$index];

        $orderProduct = OrderProduct::where($orderKey, $orderId)
            ->where('product_id', $product['product_id'])
            ->where('type_of_commodity_id', $product['type_of_commodity_id'])
            ->first();

        if (!$orderProduct) {
            $commodity = Product::find($product['product_id']);

            $fail($this->message($commodity->name));
        }

    }

    public function message(string $productName): string
    {
        return "The product $productName doesnt exists in the $this->orderType.";
    }
}
