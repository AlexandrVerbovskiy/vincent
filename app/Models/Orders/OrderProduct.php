<?php

namespace App\Models\Orders;

use App\Models\BaseModel;
use App\Models\Product;
use App\Models\TypeOfCommodity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderProduct extends BaseModel
{
    use HasFactory;

    protected $table = 'order_products';

    protected $with = [
        'commodity',
        'typeOfCommodity',
    ];

    protected $fillable = [
        'sale_order_id',
        'purchase_order_id',
        'product_id',
        'type_of_commodity_id',
        'quantity',
        'available_quantity',
        'unit_price',
    ];

    public function commodity()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function typeOfCommodity()
    {
        return $this->belongsTo(TypeOfCommodity::class, 'type_of_commodity_id', 'id');
    }
}
