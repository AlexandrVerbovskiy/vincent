<?php

namespace App\Http\Controllers\Shipments;

use App\Exports\Excel\ShipmentExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shipment\DeleteRequest;
use App\Http\Requests\Shipment\SortRequest;
use App\Http\Requests\Shipment\StoreRequest;
use App\Http\Requests\Shipment\UpdateRequest;
use App\Models\Commodity;
use App\Models\Container;
use App\Models\Depot;
use App\Models\EstimatedTimeAccomplishment;
use App\Models\Port;
use App\Models\Shipment;
use App\Models\TypeOfCommodity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ShipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Shipments/Shipment');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $saleOrders = Shipment::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($saleOrders);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        DB::transaction(function () use ($request) {
            $shipment = Shipment::create([
                'booking_number' => $request->validated('booking_number'),
                'shipping_line_quote_id' => $request->validated('shipping_line_quote.id'),
                'container_id' => Container::firstOrCreate(['name' => $request->validated('container')])->id,
                'containers_number' => $request->validated('containers_number'),
                'booking_status' => $request->validated('booking_status'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'type_of_commodity_id' => TypeOfCommodity::firstOrCreate(['name' => $request->validated('type_of_commodity')])->id,
                'origin_place_id' => $request->validated('origin_place.id'),
                'port_loading_id' => Port::firstOrCreate(['name' => $request->validated('port_loading')])->id,
                'first_discharge_port_id' => Port::firstOrCreate(['name' => $request->validated('first_discharge_port')])->id,
                'port_destination_id' => Port::firstOrCreate(['name' => $request->validated('port_destination')])->id,
                'empty_depot_id' => Depot::firstOrCreate(['name' => $request->validated('empty_depot')])->id,
                'terminal_id' => $request->validated('terminal.id'),
                'vessel_id' => $request->validated('vessel.id'),
                'voyage_number' => $request->validated('voyage_number'),
                //        <-- dates --->
                'si_cutoff' => $request->validated('si_cutoff'),
                'vgm_cutoff' => $request->validated('vgm_cutoff'),
                'fcl_cutoff' => $request->validated('fcl_cutoff'),
                'estimated_departure_date' => $request->validated('estimated_departure_date'),
                'cargo_cutoff' => $request->validated('cargo_cutoff'),
                //        <----->

                // ETA (many to many)

                'shipper_id' => $request->has('shipper.id') ? $request->validated('shipper.id') : null,
                'consignee_id' => $request->has('consignee.id') ? $request->validated('consignee.id') : null,
                'notify_party_id' => $request->has('notify_party.id') ? $request->validated('notify_party.id') : null,

                'hs_code' => $request->validated('hs_code'),
                'quote_reference' => $request->validated('quote_reference'),

                'note' => $request->validated('note'),
            ]);

            foreach ($request->validated('ETA') as $eta) {
                $shipment->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
            }
        });

        return redirect()->back()->with('message', __('shipment.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Shipment $shipment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shipment $shipment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Shipment $shipment)
    {
        DB::transaction(function () use ($request,$shipment) {
            $shipingLineQuote =  $request->validated('shipping_line_quote.id');

            $shipment->update([
                'booking_number' => $request->validated('booking_number'),
                'shipping_line_quote_id' => $shipingLineQuote ?:null,
                'container_id' => Container::firstOrCreate(['name' => $request->validated('container')])->id,
                'containers_number' => $request->validated('containers_number'),
                'booking_status' => $request->validated('booking_status'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'type_of_commodity_id' => TypeOfCommodity::firstOrCreate(['name' => $request->validated('type_of_commodity')])->id,
                'origin_place_id' => $request->validated('origin_place.id'),
                'port_loading_id' => Port::firstOrCreate(['name' => $request->validated('port_loading')])->id,
                'first_discharge_port_id' => Port::firstOrCreate(['name' => $request->validated('first_discharge_port')])->id,
                'port_destination_id' => Port::firstOrCreate(['name' => $request->validated('port_destination')])->id,
                'empty_depot_id' => Depot::firstOrCreate(['name' => $request->validated('empty_depot')])->id,
                'terminal_id' => $request->validated('terminal.id'),
                'vessel_id' => $request->validated('vessel.id'),
                'voyage_number' => $request->validated('voyage_number'),
                //        <-- dates --->
                'si_cutoff' => $request->validated('si_cutoff'),
                'vgm_cutoff' => $request->validated('vgm_cutoff'),
                'fcl_cutoff' => $request->validated('fcl_cutoff'),
                'estimated_departure_date' => $request->validated('estimated_departure_date'),
                'cargo_cutoff' => $request->validated('cargo_cutoff'),
                //        <----->

                // ETA (many to many)

                'shipper_id' => $request->has('shipper.id') ? $request->validated('shipper.id') : null,
                'consignee_id' => $request->has('consignee.id') ? $request->validated('consignee.id') : null,
                'notify_party_id' => $request->has('notify_party.id') ? $request->validated('notify_party.id') : null,

                'hs_code' => $request->validated('hs_code'),
                'quote_reference' => $request->validated('quote_reference'),
                'note' => $request->validated('note'),
            ]);


            $shipment->etas()->detach();

            foreach ($request->validated('ETA') as $eta) {
                $shipment->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
            }
        });

        return redirect()->back()->with('message', __('shipment.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, Shipment $shipment)
    {
        $shipment->etas()->detach();
        $shipment->delete();

        return redirect()->back()->with('message', __('shipment.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'shipments_' . now() . '.xlsx';

        return Excel::download(new ShipmentExport($request->input()), $fileName);
    }
}
