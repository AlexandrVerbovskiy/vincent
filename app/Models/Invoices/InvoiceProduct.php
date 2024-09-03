<?php

namespace App\Models\Invoices;

use App\Models\BaseModel;
use App\Models\Product;
use App\Models\TypeOfCommodity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoiceProduct extends BaseModel
{
    use HasFactory;

    protected $table = 'invoice_products';

    protected $with = [
        'commodity',
    ];

    protected $fillable = [
        'proforma_invoice_id',
        'commercial_invoice_id',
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
