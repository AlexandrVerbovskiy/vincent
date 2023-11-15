<?php

namespace App\Models\LogisticQuotes;

use App\Models\ChargeUnit;
use App\Models\Currency;
use App\Models\Shipment;
use App\Models\ShippingCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingLineQuote extends Model
{
    use HasFactory;

    protected $table = 'shipping_line_quotes';

    protected $with = ['shippingCompany'];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'shipping_company_id',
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
        'destination_port_name',
        'destination_country',
        'free_time_port_of_loading',
        'commodity',
        'container_size',
        'container_type',
        'rate_types',
        'currency_id',
        'amount',
        'charge_unit_id',

        'sea',
        'bunker',
        'othc',
        'carrier_security_fee',
        'ems_scc',
        'destination_land_freight',
        'document_fee',
        'destination_thc',
        'destination_doc_fee',
        'equipment_maintenance_fee',
        'cleaning_charge_destination',
        'customs_doc_fee_destination',
        'local_supplementary_charge_dest',
        'cargo_release_fee',
        'sealing_charge_destination',
        'tax_import',
        'overall_freight_rate'
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('shipping_companies', 'shipping_companies.id', '=', 'shipping_line_quotes.shipping_company_id')
            ->leftJoin('charge_units', 'charge_units.id', '=', 'shipping_line_quotes.charge_unit_id')
            ->leftJoin('currencies', 'currencies.id', '=', 'shipping_line_quotes.currency_id')
            ->select( 'shipping_line_quotes.*')
            ->groupBy('shipping_line_quotes.id')
            ->with('shippingCompany','chargeUnit','currency');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                if (str_contains($column, '.')) {
                    // Split the column by dot and get the table and field names
                    $relations = explode('.', $column);

                    //  if model has not relation has not
                    if (count($relations) <= 2){
                        $relation = $relations[0];
                        $field = $relations[1];

                        $query->orWhereHas($relation, function ($query) use ($field, $value) {
                            $query->where($field, 'LIKE', "%$value%");
                        });
                    }else{
                        for($i = 0; $i < count($relations) - 2; $i++){
                            $currentRelation = $relations[$i];
                            $nextRelation = $relations[$i + 1];
                            $field = $relations[count($relations) - 1];

                            $query->orWhereHas($currentRelation, function ($query) use ($field, $value,$nextRelation) {
                                $query->whereHas($nextRelation, function ($query) use ($field, $value) {
                                    $query->where($field, 'LIKE', "%$value%");
                                });
                            });
                        }
                    }
                } else {
                    // If there's no dot in the column name, perform a regular OR condition
                    $query->orWhere($column, 'LIKE', "%$value%");
                }
            }
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    public function chargeUnit()
    {
        return $this->belongsTo(ChargeUnit::class);
    }
}
