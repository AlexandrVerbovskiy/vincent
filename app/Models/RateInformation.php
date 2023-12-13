<?php

namespace App\Models;

use App\Models\LogisticQuotes\ShippingLineQuote;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateInformation extends Model
{
    use HasFactory;

    protected $table = 'rate_informations';

    protected $fillable = [
        'rate_start_date',
        'rate_end_date',
        'quote_contract_reference',
        'routing_party',
        'origin_country',
        'load_port_code',
        'load_port_name',
        'transshipment_port_code',
        'transshipment_port_name',
        'destination_port_code',
        'destination_country',
        'free_time_port_of_loading',
        'commodity_id',
        'container_size',
        'container_type',
        'rate_types',
        'per_container_shipment',
        'currency',
        'amount',
    ];

    protected $casts = [
        'rate_start_date'  => 'date:d-m-Y',
        'rate_end_date'  => 'date:d-m-Y',
    ];

    public function commodity()
    {
        return $this->belongsTo(Commodity::class);
    }
}
