<?php

namespace App\Models;

use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\Parties\Party;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Shipment extends BaseModel
{
    use HasFactory;

    protected $table = 'shipments';

    protected $with = [
        'shippingLineQuote'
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

        'consignee_id',
        'consignee_raw',
        'shipper_id',
        'shipper_raw',
        'notify_part_id',
        'notify_party_raw',

        'hs_code',
        'quote_reference',
        'note',
        'sale_order_id',
    ];

    public static function createFromRequest(Request $request): Shipment
    {
        return Shipment::create([
            'booking_number' => $request->validated('booking_number'),
            'shipping_line_quote_id' => $request->validated('shipping_line_quote_id'),
            'container_id' => $request->validated('container_id'),
            'containers_number' => $request->validated('containers_number'),
            'booking_status' => $request->validated('booking_status'),
            'commodity_id' => $request->validated('commodity_id'),
            'type_of_commodity_id' => $request->validated('type_of_commodity_id'),
            'origin_place_id' => $request->validated('origin_place_id'),
            'port_loading_id' => $request->validated('port_loading_id'),
            'first_discharge_port_id' => $request->validated('first_discharge_port_id'),
            'port_destination_id' => $request->validated('port_destination_id'),
            'empty_depot_id' => Depot::firstOrCreate(['name' => $request->validated('empty_depot')])->id,
            'terminal_id' => $request->validated('terminal.id'),
            'vessel_id' => $request->validated('vessel.id'),
            'voyage_number' => $request->validated('voyage_number'),
            'si_cutoff' => $request->validated('si_cutoff'),
            'vgm_cutoff' => $request->validated('vgm_cutoff'),
            'fcl_cutoff' => $request->validated('fcl_cutoff'),
            'estimated_departure_date' => $request->validated('estimated_departure_date'),
            'cargo_cutoff' => $request->validated('cargo_cutoff'),
            'shipper_id' => $request->validated('shipper.id'),
            'shipper_raw' => $request->validated('shipper.raw_data'),
            'consignee_id' => $request->validated('consignee.id'),
            'consignee_raw' => $request->validated('consignee.raw_data'),
            'notify_party_id' => $request->validated('notify_party.id'),
            'notify_party_raw' => $request->validated('notify_party.raw_data'),
            'hs_code' => $request->validated('hs_code'),
            'quote_reference' => $request->validated('quote_reference'),
            'note' => $request->validated('note'),
            'sale_order_id' => $request->validated('sale_order_id'),
        ]);
    }

    public function updateFromRequest(Request $request): bool
    {
        return $this->update([
            'booking_number' => $request->validated('booking_number'),
            'shipping_line_quote_id' => $request->validated('shipping_line_quote_id'),
            'container_id' => $request->validated('container_id'),
            'containers_number' => $request->validated('containers_number'),
            'booking_status' => $request->validated('booking_status'),
            'commodity_id' => $request->validated('commodity_id'),
            'type_of_commodity_id' => $request->validated('type_of_commodity_id'),
            'origin_place_id' => $request->validated('origin_place_id'),
            'port_loading_id' => $request->validated('port_loading_id'),
            'first_discharge_port_id' => $request->validated('first_discharge_port_id'),
            'port_destination_id' => $request->validated('port_destination_id'),
            'empty_depot_id' => Depot::firstOrCreate(['name' => $request->validated('empty_depot')])->id,
            'terminal_id' => $request->validated('terminal.id'),
            'vessel_id' => $request->validated('vessel.id'),
            'voyage_number' => $request->validated('voyage_number'),
            'si_cutoff' => $request->validated('si_cutoff'),
            'vgm_cutoff' => $request->validated('vgm_cutoff'),
            'fcl_cutoff' => $request->validated('fcl_cutoff'),
            'estimated_departure_date' => $request->validated('estimated_departure_date'),
            'cargo_cutoff' => $request->validated('cargo_cutoff'),
            'shipper_id' => $request->validated('shipper.id'),
            'shipper_raw' => $request->validated('shipper.raw_data'),
            'consignee_id' => $request->validated('consignee.id'),
            'consignee_raw' => $request->validated('consignee.raw_data'),
            'notify_party_id' => $request->validated('notify_party.id'),
            'notify_party_raw' => $request->validated('notify_party.raw_data'),
            'hs_code' => $request->validated('hs_code'),
            'quote_reference' => $request->validated('quote_reference'),
            'note' => $request->validated('note'),
            'sale_order_id' => $request->validated('sale_order_id'),
        ]);

    }

    private static function leftJoinRelations(): Builder
    {
        return self::query()
            ->leftJoin('shipping_line_quotes', 'shipping_line_quotes.id', '=', 'shipments.shipping_line_quote_id')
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
            ->leftJoin('parties as notify_party', 'notify_party.id', '=', 'shipments.notify_party_id');
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('shipments.*',)
            ->groupBy('shipments.id')
            ->with([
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
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function etas()
    {
        return $this->belongsToMany(EstimatedTimeAccomplishment::class, 'shipment_estimated_time', 'shipment_id', 'estimated_time_id');
    }

    public function shippingLineQuote()
    {
        return $this->belongsTo(ShippingLineQuote::class, 'shipping_line_quote_id')
            ->with(['shippingCompany']);
    }

    public function container()
    {
        return $this->belongsTo(Container::class);
    }

    public function commodity()
    {
        return $this->belongsTo(Product::class,'commodity_id');
    }

    public function typeOfCommodity()
    {
        return $this->belongsTo(TypeOfCommodity::class);
    }

    public function originPlace()
    {
        return $this->belongsTo(Country::class, 'origin_place_id');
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
        return $this->belongsTo(VesselCodeLiner::class, 'vessel_id');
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
