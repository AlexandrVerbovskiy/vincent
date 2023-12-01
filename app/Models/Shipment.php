<?php

namespace App\Models;

use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\Parties\Party;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $table = 'shipments';

    protected $hidden = [
        'shipping_line_quote_id',
        'container_id',
        'commodity_id',
        'type_of_commodity_id',
        'origin_place_id',
        'port_loading_id',
        'first_discharge_port_id',
        'port_destination_id',
        'empty_depot_id',
        'terminal_id',
        'vessel_id',
        'shipper_id',
        'consignee_id',
        'notify_party_id',

        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'booking_number',
        'shipping_line_quote_id',
        'container_id',
        'containers_number',
        'booking_status',
        'commodity_id',
        'type_of_commodity_id',
        'origin_place_id',
        'port_loading_id',
        'first_discharge_port_id',
        'port_destination_id',
        'empty_depot_id',
        'terminal_id',
        'vessel_id',
        'voyage_number',
        //        <-- dates --->
        'si_cutoff',
        'vgm_cutoff',
        'fcl_cutoff',
        'estimated_departure_date',
        'cargo_cutoff',
        //        <----->

        // ETA (many to many)

        'shipper_id',
        'consignee_id',
        'notify_party_id',

        'hs_code',
        'quote_reference',
        'note',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('shipping_line_quotes', 'shipping_line_quotes.id', '=', 'shipments.shipping_line_quote_id')
            ->leftJoin('shipping_companies', 'shipping_companies.id', '=', 'shipping_line_quotes.shipping_company_id')
            ->leftJoin('containers', 'containers.id', '=', 'shipments.container_id')
            ->leftJoin('commodities', 'commodities.id', '=', 'shipments.commodity_id')
            ->leftJoin('countries', 'countries.id', '=', 'shipments.origin_place_id')
            ->leftJoin('ports as port_loading', 'port_loading.id', '=', 'shipments.port_loading_id')
            ->leftJoin('ports as first_discharge_port', 'first_discharge_port.id', '=', 'shipments.first_discharge_port_id')
            ->leftJoin('ports as port_destination', 'port_destination.id', '=', 'shipments.port_destination_id')
            ->leftJoin('depots', 'depots.id', '=', 'shipments.empty_depot_id')
            ->leftJoin('terminals', 'terminals.id', '=', 'shipments.terminal_id')
            ->leftJoin('vessel_code_liners as vessels', 'vessels.id', '=', 'shipments.vessel_id')
            ->leftJoin('parties as shipper', 'shipper.id', '=', 'shipments.shipper_id')
            ->leftJoin('parties as consignee', 'consignee.id', '=', 'shipments.consignee_id')
            ->leftJoin('parties as notify_party', 'notify_party.id', '=', 'shipments.notify_party_id')
            ->select(
                'shipments.*',
            )
            ->groupBy('shipments.id')
            ->with(
                'shippingLineQuote',
                'container',
                'commodity',
                'typeOfCommodity',
                'originPlace',
                'portLoading',
                'firstDischargePort',
                'portDestination',
                'emptyDepot',
                'terminal',
                'vessel',
                'shipper',
                'consignee',
                'notifyParty',
                'etas'
            );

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

        if (!empty($options['filters']['etaRange'])) {
            $etaRange = $options['filters']['etaRange'];

            $query->whereHas('etas', function ($subquery) use ($etaRange) {
                $subquery->whereBetween('date', [
                    Carbon::create($etaRange[0])->format('Y-m-d'),
                    Carbon::create($etaRange[1])->format('Y-m-d')
                ]);
            });
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function etas()
    {
        return $this->belongsToMany(EstimatedTimeAccomplishment::class, 'shipment_estimated_time', 'shipment_id', 'estimated_time_id');
    }

    public function shippingLineQuote()
    {
        return $this->belongsTo(ShippingLineQuote::class,'shipping_line_quote_id')
            ->with(['shippingCompany']);
    }

    public function container()
    {
        return $this->belongsTo(Container::class);
    }

    public function commodity()
    {
        return $this->belongsTo(Commodity::class);
    }

    public function typeOfCommodity()
    {
        return $this->belongsTo(TypeOfCommodity::class);
    }

    public function originPlace()
    {
        return $this->belongsTo(Country::class,'origin_place_id');
    }

    public function portLoading()
    {
        return $this->belongsTo(Port::class);
    }

    public function firstDischargePort()
    {
        return $this->belongsTo(Port::class);
    }

    public function portDestination()
    {
        return $this->belongsTo(Port::class);
    }

    public function emptyDepot()
    {
        return $this->belongsTo(Depot::class);
    }

    public function terminal()
    {
        return $this->belongsTo(Terminal::class);
    }

    public function vessel()
    {
        return $this->belongsTo(VesselCodeLiner::class,'vessel_id');
    }

    public function shipper()
    {
        return $this->belongsTo(Party::class);
    }

    public function consignee()
    {
        return $this->belongsTo(Party::class);
    }

    public function notifyParty()
    {
        return $this->belongsTo(Party::class);
    }
}
