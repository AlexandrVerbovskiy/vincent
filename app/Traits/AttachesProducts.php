<?php

namespace App\Traits;

use App\Models\Invoices\InvoiceProduct;
use App\Models\Orders\OrderProduct;
use Illuminate\Http\Request;

trait AttachesProducts
{
    public function attachProducts(Request $request): void
    {
        $hasProducts = count($this->products);

        $requestProducts = $request->validated('products');

        if ($hasProducts) {
            foreach ($requestProducts as $productRequest) {
                $product = $this->setAvailableQuantity($productRequest);

                $this->products()->updateOrCreate(['id' => $product['id']], $product);
            }

            $this->removeHasManyProducts($requestProducts);
        } else {
            foreach ($requestProducts as $productRequest) {
                $product = $this->setAvailableQuantity($productRequest);

                $this->products()->create($product);
            }
        }
    }

    public function detachModelProductsProducts(
        OrderProduct|InvoiceProduct $modelClass,
        string                      $orderKey
    )
    {
        $products = $this->products;

        if ($products){
            foreach ($products as $product) {
                $updateModel = $this->getParentModel($modelClass,$orderKey,$product->toArray());

                if ($updateModel){
                    $updateModel->available_quantity += $product->quantity;
                    $updateModel->save();
                }
            }

            $this->products()->delete();
        }
    }

    public function updateModelProductAvailableQuantity(
        OrderProduct|InvoiceProduct $modelClass,
        string                      $orderKey
    ): void
    {
        $products = request('products');

        if ($products) {
            foreach ($products as $product) {
                $orderProduct = $this->getParentModel($modelClass,$orderKey,$product);

                if ($orderProduct) {
                    $orderProduct->available_quantity = $orderProduct->available_quantity - $product['quantity'];
                    $orderProduct->save();
                }
            };
        }
    }

    protected function removeHasManyProducts(array $items): void
    {
        $requestProductIds = array_column($items, 'id');

        $this->products()->whereNotIn('id', $requestProductIds)->delete();
    }

    public function setAvailableQuantity(array $product)
    {
        $product['available_quantity'] = $product['quantity'];

        return $product;
    }

    private function getParentModel($modelClass,$orderKey,$product)
    {
        $orderKey = $orderKey . '_id';
        $orderId = $this->getAttribute($orderKey);

        return $modelClass::where($orderKey, $orderId)
            ->where('product_id', $product['product_id'])
            ->where('type_of_commodity_id', $product['type_of_commodity_id'])
            ->first();
    }
}
