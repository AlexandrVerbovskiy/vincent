<?php

namespace App\Http\Controllers\Parties;

use App\Exports\Excel\ExporterExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Exporter\DeleteRequest;
use App\Http\Requests\Exporter\SortRequest;
use App\Http\Requests\Exporter\StoreRequest;
use App\Http\Requests\Exporter\UpdateRequest;
use App\Models\Parties\Exporter;
use App\Models\Street;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ExporterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Parties/Exporter');
    }

    public function get(SortRequest $request)
    {
        $buyers = Exporter::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($buyers);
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
        $street = Street::firstOrCreate(['name' => $request->validated('street_names')]);

        $buyer = Exporter::create($request->validated());

        $buyer->streets()->attach($street->id);

        return redirect()->back()->with('message', __('exporter.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Exporter $exporter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Exporter $exporter)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Exporter $exporter, Street $street)
    {
        $streetNames = explode(',', $request->validated('street_names'));

        $streets = collect($streetNames)->map(function ($streetName) use ($street) {
            return $street->firstOrCreate(['name' => $streetName]);
        });

        $exporter->streets()->sync($streets->pluck('id'));

        $exporter->update($request->validated());

        return redirect()->back()->with('message', __('exporter.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,Exporter $exporter)
    {
        $exporter->delete();

        return redirect()->back()->with('message', __('exporter.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'consignees_' . now() .'.xlsx';

        return Excel::download(new ExporterExport($request->input()), $fileName);
    }
}
