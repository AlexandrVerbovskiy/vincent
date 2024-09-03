<?php

namespace App\Rules\Orders;

use App\Models\Orders\OrderProduct;
use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class ValidOrderProductQuantity implements ValidationRule
{
    private string $orderType;
    private Request $request;

    public function __construct(string $orderType)
    {
        $this->orderType = $orderType;
        $this->request = request();
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $index = explode('.', $attribute)[1];
        $orderKey = $this->orderType . '_id';
        $orderId = $this->request->input($orderKey);
        $product = $this->request->input('products')[$index];

        if ($orderId) {
            $orderProduct = OrderProduct::where($orderKey, $orderId)
                ->where('product_id', $product['product_id'])
                ->where('type_of_commodity_id', $product['type_of_commodity_id'])
                ->first();

            if ($orderProduct && $orderProduct->available_quantity < $product['quantity']) {
                $fail($this->message($orderProduct->available_quantity));
            }
        }
    }

    public function message(int $quantiy): string
    {
        return "Only $quantiy available for this $this->orderType ";
    }
}
