<?php

namespace App\Http\Controllers\LogisticQuotes;

use App\Exports\Excel\ShippingLineQuoteExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\DeleteRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\SortRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\StoreRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\UpdateRequest;
use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\RateInformation;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ShippingLineQuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/LogisticQuotes/ShippingLineQuote');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $parties = ShippingLineQuote::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($parties);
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
        $data = $request->validated();

        $rateInformation = RateInformation::create($request->validated('rate_information'));

        $data['rate_information_id'] = $rateInformation->id;

        ShippingLineQuote::create($data);

        return redirect()->back()->with('message', __('shippingLine.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ShippingLineQuote $shippingLine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ShippingLineQuote $shippingLine)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ShippingLineQuote $shippingLine)
    {
        $shippingLine->update($request->validated());
        $shippingLine->rateInformation->update($request->validated('rate_information'));

        return redirect()->back()->with('message', __('shippingLine.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, ShippingLineQuote $shippingLine)
    {
        DB::transaction(function () use ($shippingLine){
            $shippingLine->rateInformation->delete();
            $shippingLine->delete();
        });

        return redirect()->back()->with('message', __('shippingLine.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'shipping_lines_' . now() . '.xlsx';

        return Excel::download(new ShippingLineQuoteExport($request->input()), $fileName);
    }
}
