<?php

namespace App\Http\Controllers\Orders;

use App\Exports\Excel\PurchaseOrderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseOrder\DeleteRequest;
use App\Http\Requests\PurchaseOrder\SortRequest;
use App\Http\Requests\PurchaseOrder\StoreRequest;
use App\Http\Requests\PurchaseOrder\UpdateRequest;
use App\Models\Attachment;
use App\Models\Commodity;
use App\Models\Country;
use App\Models\EstimatedTimeAccomplishment;
use App\Models\Incoterm;
use App\Models\Note;
use App\Models\Packing;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\Port;
use App\Models\Preffixes\LoadingPrefix;
use App\Models\PurchaseOrder;
use App\Models\Suffixes\LoadingSuffix;
use App\Models\TypeOfCommodity;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Orders/PurchaseOrder');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request): \Illuminate\Http\JsonResponse
    {
        $saleOrders = PurchaseOrder::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($saleOrders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, Attachment $attachment)
    {
        $noteId = null;

        if ($request->validated('note.other_note')) {
            $noteId = Note::create(['other_note' => $request->validated('note.other_note')])->id;
        }

        DB::transaction(function () use ($request, $noteId, $attachment) {
            $loadingPrefix = $request->validated('loading_prefix');
            $loadingSuffix = $request->validated('loading_suffix');

            $purchaseOrder = PurchaseOrder::create([
                'po_number' => $request->validated('po_number'),
                'title' => $request->validated('title'),
                'contract_date' => $request->validated('contract_date'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'type_of_commodity_id' => TypeOfCommodity::firstOrCreate(['name' => $request->validated('type_of_commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'contract_value' => $request->validated('contract_value'),
                'port_loading_id' => Port::firstOrCreate(['name' => $request->validated('port_loading')])->id,
                'loading' => $request->validated('loading'),
                'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate(['title' => $loadingPrefix])->title : null,
                'loading_suffix' => $loadingSuffix ? LoadingSuffix::firstOrCreate(['name' => $loadingSuffix])->name : null,
                'origin_country_id' => Country::find($request->validated('origin_country.id'))->id,
                'incoterm_id' => Incoterm::firstOrCreate(['title' => $request->validated('incoterm')])->id,
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'latest_date_shipment' => $request->validated('latest_date_shipment'),
                'note_id' => $noteId,
                'additional_conditions' => $request->validated('additional_conditions'),
                'document_heading_id' => $request->validated('heading.id') ?: null,
            ]);

           if ($request->validated('ETA')){
               foreach ($request->validated('ETA') as $eta) {
                   $purchaseOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
               }
           }

            if ($request->filled('payment_terms')){
                foreach ($request->validated('payment_terms') as $paymentTerm) {
                    $purchaseOrder->paymentTerms()->attach(PaymentTerm::firstOrCreate(['name' => $paymentTerm])->id);
                }
            }

            if ($request->validated('contract_terms')){
                foreach ($request->validated('contract_terms') as $contractTerm) {
                    $purchaseOrder->contractTerms()->attach($contractTerm['id']);
                }
            }

            if ($request->validated('other_terms')) {
                foreach ($request->validated('other_terms') as $otherTerm) {
                    $purchaseOrder->otherTerms()->attach($otherTerm['id']);
                }
            }

            $attachment->store($request->file('attachments'), 'purchase_order', $purchaseOrder->id);
        });

        return redirect()->back()->with('message', __('purchaseOrder.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, PurchaseOrder $purchaseOrder, Attachment $attachment)
    {
        DB::transaction(function () use ($request, $purchaseOrder, $attachment) {
            $noteID = null;
            $loadingPrefix = $request->validated('loading_prefix');
            $loadingSuffix = $request->validated('loading_suffix');

            if ($request->validated('note.id')) {
                $note = Note::find($request->validated('note.id'));
                $note->update(['other_note' => $request->validated('note.other_note')]);
                $note->save();
                $noteID = $note->id;
            } else if ($request->validated('note.other_note')) {
                $noteID = Note::create(['other_note' => $request->validated('note.other_note')])->id;
            }


            $purchaseOrder->update([
                'po_number' => $request->validated('po_number'),
                'title' => $request->validated('title'),
                'contract_date' => $request->validated('contract_date'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'type_of_commodity_id' => TypeOfCommodity::firstOrCreate(['name' => $request->validated('type_of_commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'contract_value' => $request->validated('contract_value'),
                'port_loading_id' => Port::firstOrCreate(['name' => $request->validated('port_loading')])->id,
                'loading' => $request->validated('loading'),
                'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate(['title' => $loadingPrefix])->title : null,
                'loading_suffix' => $loadingSuffix ? LoadingSuffix::firstOrCreate(['name' => $loadingSuffix])->name : null,
                'origin_country_id' => Country::find($request->validated('origin_country.id'))->id,
                'incoterm_id' => Incoterm::firstOrCreate(['title' => $request->validated('incoterm')])->id,
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'latest_date_shipment' => $request->validated('latest_date_shipment'),
                'note_id' => $noteID,
                'additional_conditions' => $request->validated('additional_conditions'),
                'document_heading_id' => $request->validated('heading.id') ?: null,
            ]);

            $purchaseOrder->etas()->detach();
            $purchaseOrder->paymentTerms()->detach();
            $purchaseOrder->contractTerms()->detach();
            $purchaseOrder->otherTerms()->detach();
            $purchaseOrder->contractTerms()->detach();

            if ($request->validated('ETA')){
                foreach ($request->validated('ETA') as $eta) {
                    $purchaseOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
                }
            }

            if ($request->has('payment_terms')){
                foreach ($request->validated('payment_terms') as $paymentTerm) {
                    $purchaseOrder->paymentTerms()->attach(PaymentTerm::firstOrCreate(['name' => $paymentTerm])->id);
                }
            }

            foreach ($request->validated('contract_terms') as $contractTerm) {
                $purchaseOrder->contractTerms()->attach($contractTerm['id']);
            }

            if ($request->validated('other_terms')) {
                foreach ($request->validated('other_terms') as $otherTerm) {
                    $purchaseOrder->otherTerms()->attach($otherTerm['id']);
                }
            }

            $attachment->store($request->file('attachments'), 'purchase_order', $purchaseOrder->id);
        });

        return redirect()->back()->with('message', __('purchaseOrder.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->etas()->detach();
        $purchaseOrder->paymentTerms()->detach();
        $purchaseOrder->contractTerms()->detach();
        $purchaseOrder->otherTerms()->detach();
        $purchaseOrder->contractTerms()->detach();

        $purchaseOrder->delete();

        return redirect()->back()->with('message', __('purchaseOrder.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'purchase_orders_' . now() . '.xlsx';

        return Excel::download(new PurchaseOrderExport($request->input()), $fileName);
    }

    public function exportToPdf(Request $request, PurchaseOrder $purchaseOrder)
    {
        $now = Carbon::now();
        $date = Carbon::create($purchaseOrder->contract_date);

        $fileNameHtml = "PO_$purchaseOrder->po_number" . '_' . $now->format('Y-m-d_H-i-s');
        $filePath = "temp/pdf/$fileNameHtml.pdf";
        $latestShipment = $purchaseOrder->latest_date_shipment ? Carbon::create($purchaseOrder->latest_date_shipment) : null;

        $deposits = [];

        if ($purchaseOrder->payment){
            $regex = '/(\d+)/';

            if (preg_match_all($regex, $purchaseOrder->payment->name, $matches)) {
                $deposits = array_map('intval', $matches[0]);
            }
        }

        $data = [
            'title' => $fileNameHtml,
            'purchaseOrderTitle' => $purchaseOrder->title ?: null,
            'heading' => $purchaseOrder->documentHeading ? $purchaseOrder->documentHeading->template : null,
            'date' => $date->format("d F Y"),
            'seller' => $purchaseOrder->seller ?: null,
            'buyer' => $purchaseOrder->buyer ? : null,
            'poNumber' => $purchaseOrder->po_number ?: "",
            'commodity' => $purchaseOrder->commodity ? $purchaseOrder->commodity->name : "",
            'typeOfCommodity' => $purchaseOrder->typeOfCommodity ? $purchaseOrder->typeOfCommodity->name : "",
            'origin' => $purchaseOrder->originCountry ? $purchaseOrder->originCountry->name : "",
            'unitMeasure' => $purchaseOrder->unitMeasure ? $purchaseOrder->unitMeasure->name: "",
            'quantity' => $purchaseOrder->quantity ?: "",
            'currency' => $purchaseOrder->currency ? $purchaseOrder->currency->code : "USD",
            'unitPrice' => $purchaseOrder->unit_price ?: "",
            'packing' => $purchaseOrder->packing ? $purchaseOrder->packing->name: "",
            'portLoading' => $purchaseOrder->portLoading ? $purchaseOrder->portLoading->name: "",
            'portLoadingCountry' => $purchaseOrder->portLoading ? strtoupper($purchaseOrder->portLoading->country->name) : "",
            'payment' => $purchaseOrder->payment ?  $purchaseOrder->payment->name : "",
            'incoterm' => $purchaseOrder->incoterm ?  $purchaseOrder->incoterm->code : "",
            'loading' => $purchaseOrder->loading ?: "",
            'loadingPrefix' => $purchaseOrder->loading_prefix,
            'loadingSuffix' => $purchaseOrder->loading_suffix,
            'latestShipment' => $latestShipment
                ? ($latestShipment->day == 1 ? strtoupper($latestShipment->format('M Y')) : strtoupper($latestShipment->format('j M Y')))
                : "",
            'container' => $purchaseOrder->container ?: "",
            'contractTerms' => $purchaseOrder->contractTerms ?: null,
            'paymentTerms' => $purchaseOrder->paymentTerms->isEmpty() ? null : $purchaseOrder->paymentTerms,
            'contractValue' => $purchaseOrder->contract_value,
            'deposits' => $deposits,
            'additionalConditions' => $purchaseOrder->additional_conditions,
            'etas' => count($purchaseOrder->etas) ? $purchaseOrder->etas : null,
            'otherTerms' => $purchaseOrder->otherTerms,
        ];

        $pdf = PDF::loadView('pdf.purchase_order', $data);

        $link = Storage::url($filePath);

        Storage::put($filePath, $pdf->output());

        return response()->json(['link' => $link]);
    }
}
