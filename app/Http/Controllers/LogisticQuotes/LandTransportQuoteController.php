<?php

namespace App\Http\Controllers\LogisticQuotes;

use App\Http\Controllers\Controller;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\SortRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\StoreRequest;
use App\Models\Attachment;
use App\Models\LogisticQuotes\LandTransportQuote;
use App\Models\LogisticQuotes\LandTransportQuoteItem;
use Illuminate\Http\Request;
use Inertia\Inertia;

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
        $data = $request->validated();

        $item = LandTransportQuoteItem::store($request->input('item'));

        $data['item_id'] = $item->id;

        $landTransportQuote = LandTransportQuote::create($data);

        Attachment::store($request->file('supporting_documents'),'land_transport_quote',$landTransportQuote->id);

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
    public function update(Request $request, LandTransportQuote $landTransportQuote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(LandTransportQuote $landTransportQuote)
    {
        $landTransportQuote->delete();

        return redirect()->back()->with('message', __('landTransportQuote.deleted'));
    }
}
