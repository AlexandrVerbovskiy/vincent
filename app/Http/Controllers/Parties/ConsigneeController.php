<?php

namespace App\Http\Controllers\Parties;

use App\Exports\Excel\ConsigneeExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Consignee\DeleteRequest;
use App\Http\Requests\Consignee\SortRequest;
use App\Http\Requests\Consignee\StoreRequest;
use App\Http\Requests\Consignee\UpdateRequest;
use App\Models\Parties\Consignee;
use App\Models\Street;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ConsigneeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Parties/Consignee');
    }

    public function get(SortRequest $request)
    {
        $buyers = Consignee::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'),$request->validated('page'));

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

        $buyer = Consignee::create($request->validated());

        $buyer->streets()->attach($street->id);

        return redirect()->back()->with('message', __('consignee.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Consignee $consignee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consignee $consignee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Consignee $consignee, Street $street)
    {
        $streetNames = explode(',', $request->validated('street_names'));

        // Создаем или находим улицы в базе данных
        $streets = collect($streetNames)->map(function ($streetName) use ($street) {
            return $street->firstOrCreate(['name' => $streetName]);
        });

        // Связываем покупателя с улицами
        $consignee->streets()->sync($streets->pluck('id'));

        $consignee->update($request->validated());

        return redirect()->back()->with('message', __('consignee.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,Consignee $consignee)
    {
        $consignee->delete();

        return redirect()->back()->with('message', __('consignee.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'consignees_' . now() .'.xlsx';

        return Excel::download(new ConsigneeExport($request->input()), $fileName);
    }
}
