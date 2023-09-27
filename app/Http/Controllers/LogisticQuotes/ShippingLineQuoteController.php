<?php

namespace App\Http\Controllers\LogisticQuotes;

use App\Exports\Excel\ShippingLineQuoteExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\DeleteRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\SortRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\StoreRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\UpdateRequest;
use App\Models\Commodity;
use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\RateInformation;
use App\Models\Setting;
use App\Models\ShippingCompany;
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

        DB::transaction(function () use ($request, $data) {
            $data['rate_information']['commodity_id'] = Commodity::firstOrCreate([
                'name' => $request->validated('rate_information.commodity'),
            ])->id;

            $data['rate_information_id'] = RateInformation::create($data['rate_information'])->id;
            $data['shipping_company_id'] = ShippingCompany::firstOrCreate($request->validated(['shipping_company']))->id;

            ShippingLineQuote::create($data);
        });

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
    public function update(UpdateRequest $request, ShippingLineQuote $shippingLine,)
    {
        $data = $request->validated();

        DB::transaction(function () use ($shippingLine, $data, $request) {
            $data['rate_information']['commodity_id'] = Commodity::updateOrCreate([
                'name' => $data['rate_information']['commodity'],
            ])->id;

            $data['rate_information_id'] = RateInformation::updateOrCreate(
                [
                    'id' => $data['rate_information']['id'],
                ],
                $data['rate_information']
            )->id;

            $data['shipping_company_id'] = ShippingCompany::updateOrCreate(
                [
                    'id' => $data['shipping_company']['id'],
                    'name'=> $data['shipping_company']['name'],
                ],
                $request->validated(['shipping_company'])
            )->id;

            $shippingLine->update($data);
        });

        return redirect()->back()->with('message', __('shippingLine.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, ShippingLineQuote $shippingLine)
    {
        DB::transaction(function () use ($shippingLine) {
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
