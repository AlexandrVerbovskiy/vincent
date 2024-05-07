<?php

namespace App\Models\Orders;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderProduct extends BaseModel
{
    use HasFactory;

    protected $table = 'order_products';

    protected $fillable = [
        'sale_order_id',
        'product_id',
        'type_of_commodity_id',
        'quantity',
        'unit_price',
    ];
}
