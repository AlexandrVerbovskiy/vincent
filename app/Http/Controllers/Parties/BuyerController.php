<?php

namespace App\Http\Controllers\Parties;

use App\Exports\Excel\BuyerExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\DeleteRequest;
use App\Http\Requests\Buyer\SortRequest;
use App\Http\Requests\Buyer\StoreRequest;
use App\Http\Requests\Buyer\UpdateRequest;
use App\Models\Parties\Buyer;
use App\Models\Street;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class BuyerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Parties/Buyer');
    }

    public function get(SortRequest $request)
    {
        $buyers = Buyer::getAllWithFilter($request->validated())->paginate($request->validated('rowsPerPage'),$columns = ['*'],$request->validated('page'));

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

        $buyer = Buyer::create($request->validated());

        $buyer->streets()->attach($street->id);

        return redirect()->back()->with('message', __('buyer.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Buyer $buyer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buyer $buyer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Buyer $buyer, Street $street)
    {
        $streetNames = explode(',', $request->validated('street_names'));

        // Создаем или находим улицы в базе данных
        $streets = collect($streetNames)->map(function ($streetName) use ($street) {
            return $street->firstOrCreate(['name' => $streetName]);
        });

        // Связываем покупателя с улицами
        $buyer->streets()->sync($streets->pluck('id'));

        $buyer->update($request->validated());

        return redirect()->back()->with('message', __('buyer.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,Buyer $buyer)
    {
        $buyer->delete();

        return redirect()->back()->with('message', __('buyer.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'buyers_' . now() .'.xlsx';

        return Excel::download(new BuyerExport($request->input()), $fileName);
    }
}
