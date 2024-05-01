<?php

namespace App\Models\Orders\SaleOrder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleOrderProduct extends Model
{
    use HasFactory;

    protected $table = 'sale_order_products';

    protected $fillable = [
        'sale_order_id',
        'product_id',
        'type_of_commodity_id',
        'quantity',
        'unit_price',
    ];
}
