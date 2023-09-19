<?php

namespace App\Http\Controllers\LogisticQuotes;

use App\Exports\Excel\LandTransportQuoteExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\DeleteRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\SortRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\StoreRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\UpdateRequest;
use App\Models\Attachment;
use App\Models\LogisticQuotes\LandTransportQuote;
use App\Models\LogisticQuotes\LandTransportQuoteItem;
use App\Models\TransportCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class LandTransportQuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/LogisticQuotes/LandTransportQuote');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $parties = LandTransportQuote::getAllWithFilter($request->validated())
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
        $company = TransportCompany::firstOrCreate([
            'name' => $request->validated('transport_company'),
        ]);

        $item = LandTransportQuoteItem::store($request->input('item'));

        $landTransportQuote = LandTransportQuote::create([
            'quote_number' => $request->validated('quote_number'),
            'transport_company_id' => $company->id,
            'rate_start_date' => $request->validated('rate_start_date'),
            'rate_end_date' => $request->validated('rate_end_date'),
            'item_id' => $item->id,
        ]);

        Attachment::store($request->file('supporting_documents'), 'land_transport_quote', $landTransportQuote->id);

        return redirect()->back()->with('message', __('landTransportQuote.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(LandTransportQuote $landTransportQuote)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LandTransportQuote $landTransportQuote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, LandTransportQuote $landTransportQuote)
    {
        DB::transaction(function () use ($landTransportQuote, $request) {
            $landTransportQuote->update($request->validated());

            $item = LandTransportQuoteItem::find($landTransportQuote->item_id);

            $item->updateWithNote($request->validated('item'));

            Attachment::store($request->file('supporting_documents'), 'land_transport_quote', $landTransportQuote->id);
        });

        return redirect()->back()->with('message', __('landTransportQuote.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, LandTransportQuote $landTransportQuote)
    {
        $landTransportQuote->delete();

        return redirect()->back()->with('message', __('landTransportQuote.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'land_transport_quotes_' . now() . '.xlsx';

        return Excel::download(new LandTransportQuoteExport($request->input()), $fileName);
    }
}
