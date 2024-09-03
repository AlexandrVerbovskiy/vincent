<?php

namespace App\Http\Controllers\LogisticQuotes;

use App\Actions\LogisticQuotes\Import\CheckImportValueAction;
use App\Actions\LogisticQuotes\Import\PrepareSheetToImportAction;
use App\Actions\LogisticQuotes\LandTransportQuote\CalculateTotalRateAction;
use App\DTO\LogisticQuotes\LandTransportQuoteDTO;
use App\Exports\Excel\LandTransportQuoteExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\DeleteRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\ImportRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\SortRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\StoreRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\UpdateRequest;
use App\Models\Attachment;
use App\Models\Currency;
use App\Models\LogisticQuotes\LandTransportQuote;
use App\Models\Note;
use App\Models\Setting;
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
        $settings = Setting::all();

        return Inertia::render('Tabs/LogisticQuotes/LandTransportQuote/LandTransportQuoteView', [
            'settings' => $settings->pluck('value', 'key')->toArray(),
        ]);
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
    public function store(
        StoreRequest $request,
        Attachment $attachment,
        Note $note,
    )
    {
        DB::transaction(function () use ($request, $attachment, $note) {
            $data = $request->validated();

            $data['transport_company_id'] = TransportCompany::firstOrCreate([
                'name' => $request->validated('transport_company'),
            ])->id;

            $data['transport_rate'] = $request->validated('total_rate_before_au_gst');

            $data['note_id'] = $note->createOrUpdate($request);

            $landTransportQuote = LandTransportQuote::create($data);

            $attachment->store($request->file('supporting_documents'), 'land_transport_quote', $landTransportQuote->id);

        });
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
    public function update(
        UpdateRequest $request,
        LandTransportQuote $landTransportQuote,
        Attachment $attachment,
        Note $note,
    )
    {
        DB::transaction(function () use ($landTransportQuote, $request, $attachment, $note) {
            $landTransportQuoteDto = new LandTransportQuoteDTO($request->validated());
            $landTransportQuoteDto->transport_company_id = TransportCompany::firstOrCreate([
                'name' => $request->validated('transport_company'),
            ])->id;
            $landTransportQuoteDto->transport_rate = $request->validated('total_rate_before_au_gst');
            $landTransportQuoteDto->note_id = $note->createOrUpdate($request);

            $landTransportQuote->update($landTransportQuoteDto->all());

            $attachment->store($request->file('supporting_documents'), 'land_transport_quote', $landTransportQuote->id);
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

    public function import(ImportRequest $request, LandTransportQuote $landTransportQuote)
    {
        $offset = $request->validated('header_offset');
        $file = $request->file('file')[0]->getRealPath();
        $rateStartDate = $request->validated('validity')[0];
        $rateStartEnd = $request->validated('validity')[0];
        $defaultCurrency = Currency::where('code', $request->validated('default_currency'))->first();
        $data = PrepareSheetToImportAction::run($file, $offset);

        foreach ($data as $item) {

            $mergedArray = [];
            $mergedArray['rate_start_date'] = $rateStartDate;
            $mergedArray['rate_end_date'] = $rateStartEnd;
            $mergedArray['transport_company_id'] = TransportCompany::firstOrCreate(['name' => $request->validated('headers.transport_company')])->id;

            foreach ($request->validated('headers') as $header => $currentHeader) {
                if (array_key_exists($currentHeader, $item)) {
                    $mergedArray[$header] = CheckImportValueAction::run($item[$currentHeader], $currentHeader, $defaultCurrency);
                }
            }

            $mergedArray = CalculateTotalRateAction::run($mergedArray, $defaultCurrency);

            $landTransportQuote->create($mergedArray);
        };

        return redirect()->back()->with('message', __('landTransportQuote.imported'));
    }
}
