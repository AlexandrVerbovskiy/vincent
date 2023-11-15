<?php

namespace App\Http\Controllers\LogisticQuotes;

use App\Actions\LogisticQuotes\Import\CheckImportValueAction;
use App\Actions\LogisticQuotes\Import\PrepareSheetToImportAction;
use App\Actions\LogisticQuotes\ShippingLineQuotes\CalculateOverallFreightRateAction;
use App\Exports\Excel\ShippingLineQuoteExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\DeleteRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\ImportRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\SortRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\StoreRequest;
use App\Http\Requests\LogisticQuotes\ShippingLineQuote\UpdateRequest;
use App\Models\ChargeUnit;
use App\Models\Currency;
use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\ShippingCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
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
            $data['shipping_company_id'] = ShippingCompany::updateOrCreate([
                'name' => $request->validated('shipping_company.name'),
            ],$request->validated(['shipping_company']))->id;

            $data['currency_id'] = $request->validated('currency.id');

            $data['charge_unit_id'] = $request->validated('charge_unit') ?
                ChargeUnit::firstOrCreate(['name' => $request->validated('charge_unit')])->id :
                null;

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
            $data['shipping_company_id'] = ShippingCompany::updateOrCreate([
                'id' => $request->validated('shipping_company.id'),
                'name' => $request->validated('shipping_company.name'),
            ],$request->validated(['shipping_company']))->id;

            $data['currency_id'] = $request->validated('currency.id');

            $data['charge_unit_id'] = $request->validated('charge_unit') ?
                ChargeUnit::firstOrCreate(['name' => $request->validated('charge_unit')])->id :
                null;

            $shippingLine->update($data);
        });

        return redirect()->back()->with('message', __('shippingLine.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, ShippingLineQuote $shippingLine)
    {
        $shippingLine->delete();

        return redirect()->back()->with('message', __('shippingLine.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'shipping_lines_' . now() . '.xlsx';

        return Excel::download(new ShippingLineQuoteExport($request->input()), $fileName);
    }

    public function import(ImportRequest $request)
    {
        $offset = $request->validated('header_offset');
        $file = $request->file('file')[0]->getRealPath();
        $defaultCurrency = Currency::where('code',$request->validated('default_currency'))->first();

        $data = PrepareSheetToImportAction::run($file, $offset);

        foreach ($data as $item) {
            $mergedArray = [];
            $mergedArray['rate_start_date'] = $request->validated('validity')[0];
            $mergedArray['rate_end_date'] = $request->validated('validity')[0];
            $mergedArray['shipping_company_id'] = ShippingCompany::firstOrCreate(['name' => $request->validated('headers.shipping_company')])->id;
            $mergedArray['currency_id'] = $request->validated('currency.id');

            foreach ($request->validated('headers') as $header => $currentHeader) {
                if (array_key_exists($currentHeader, $item)) {
                    $mergedArray[$header] = CheckImportValueAction::run($item[$currentHeader], $currentHeader, $request->validated('default_currency'));
                }
            }

            $mergedArray = CalculateOverallFreightRateAction::run($mergedArray);

            $shippingLineQuote = ShippingLineQuote::create($mergedArray);
        };

        return redirect()->back()->with('message', __('landTransportQuote.imported'));
    }
}
