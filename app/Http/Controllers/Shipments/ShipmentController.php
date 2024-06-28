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
        return Inertia::render('Tabs/Shipments/Shipment/ShipmentView');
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
            $shipment = Shipment::createFromRequest($request);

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
            $shipment->updateFromRequest($request);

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
