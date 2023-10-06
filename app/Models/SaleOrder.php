<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleOrder extends Model
{
    use HasFactory;

    protected $table = 'sale_orders';

    protected $fillable = [
        'heading',
        'title',
        'contract_number',
        'buyer_id',
        'seller_id',
        'commodity_id',
        'quantity',
        'quantity_tolerance',
        'container_id',
        'unit_price',
        'currency_id',
        'unit_measure_id',
        'total_value',
        'contract_value',
        'port_discharge_id',
        'port_destination_id',
        'incoterm_id',
        'packing_id',
        'payment_id',
        'payment_term_id',
        //        ETA
        'shipment_schedule',
        'loading_requirement',
        'seller_bank_id',
        'bl_instruction_id',
        'note_id',
        'additional_conditions',
    ];
}
