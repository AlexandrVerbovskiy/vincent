<?php

namespace App\Models\Orders\PurchaseOrder;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseOrderProduct extends BaseModel
{
    use HasFactory;

    protected $table = 'purchase_order_products';

    protected $fillable = [
        'purhcase_order_id',
        'product_id',
        'type_of_commodity_id',
        'quantity',
        'unit_price',
    ];
}
