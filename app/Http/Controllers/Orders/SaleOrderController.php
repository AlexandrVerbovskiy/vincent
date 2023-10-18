<?php

namespace App\Http\Controllers\Orders;

use App\Exports\Excel\SaleOrderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Orders\SalerOrder\SortRequest;
use App\Http\Requests\SaleOrder\DeleteRequest;
use App\Http\Requests\SaleOrder\StoreRequest;
use App\Http\Requests\SaleOrder\UpdateRequest;
use App\Models\BillOfLadingInstruction;
use App\Models\Commodity;
use App\Models\Container;
use App\Models\Document;
use App\Models\EstimatedTimeAccomplishment;
use App\Models\Incoterm;
use App\Models\Note;
use App\Models\Packing;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\Port;
use App\Models\SaleOrder;
use App\Models\SellerBank;
use App\Services\DompdfService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

class SaleOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Orders/SaleOrder');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $saleOrders = SaleOrder::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

//        $saleOrdersJson = $saleOrders->toJson();
//
//        // Define the file path where you want to save the JSON data
//        $filePath = storage_path('app/sale_orders.json');
//
//        // Save the JSON data to a file
//        file_put_contents($filePath, $saleOrdersJson);

        return response()->json($saleOrders);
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
        DB::transaction(function () use ($request) {
            $blInstruction = BillOfLadingInstruction::firstOrCreate($request->validated('bl_instructions'));

            foreach ($request->validated('contract_terms') as $contractTerm) {
                $blInstruction->contractTerms()->attach($contractTerm['id']);
            }

            $saleOrder = SaleOrder::create([
                'heading' => $request->validated('heading'),
                'title' => $request->validated('heading'),
                'contract_number' => $request->validated('contract_number'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'container_id' => Container::firstOrCreate(['name' => $request->validated('container')])->id,
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'total_value' => $request->validated('total_value'),
                'contract_value' => $request->validated('contract_value'),
                'port_discharge_id' => Port::firstOrCreate(['name' => $request->validated('port_discharge')])->id,
                'port_destination_id' => Port::firstOrCreate(['name' => $request->validated('port_destination')])->id,
                'incoterm_id' => $request->validated('incoterm.id'),
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'payment_term_id' => PaymentTerm::firstOrCreate(['name' => $request->validated('payment_term')])->id,
                'shipment_schedule' => $request->validated('shipment_schedule'),
                'loading_requirement' => $request->validated('loading_requirement'),
                'seller_bank_id' => SellerBank::firstOrCreate($request->validated('seller_bank'))->id,
                'bl_instruction_id' => $blInstruction->id,
                'note_id' => Note::create(['other_note' => $request->validated('note.other_note')])->id,
                'additional_conditions' => $request->validated('additional_conditions'),
            ]);

            foreach ($request->validated('ETA') as $eta) {
                $saleOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
            }

            if ($request->validated('documents')) {
                foreach ($request->validated('documents') as $document) {
                    $saleOrder->documents()->attach($document['id']);
                }
            }
        });

        return redirect()->back()->with('message', __('saleOrder.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(SaleOrder $saleOrder)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SaleOrder $saleOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, SaleOrder $saleOrder)
    {
        DB::transaction(function () use ($request, $saleOrder) {
            $sellerBank = SellerBank::find($request->validated('seller_bank.id'));
            $sellerBank->update($request->validated('seller_bank'));
            $sellerBank->save();

            $billOfLadingInstruction = BillOfLadingInstruction::find($request->validated('bl_instructions.id'));
            $billOfLadingInstruction->update($request->validated('bl_instructions'));
            $billOfLadingInstruction->contractTerms()->detach();

            foreach ($request->validated('contract_terms') as $contractTerm) {
                $billOfLadingInstruction->contractTerms()->attach($contractTerm['id']);
            }

            $billOfLadingInstruction->save();

            $note = Note::find($request->validated('note.id'));
            $note->update(['other_note' => $request->validated('note.other_note')]);
            $note->save();

            $saleOrder->update([
                'heading' => $request->validated('heading'),
                'title' => $request->validated('heading'),
                'contract_number' => $request->validated('contract_number'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'container_id' => Container::firstOrCreate(['name' => $request->validated('container')])->id,
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'total_value' => $request->validated('total_value'),
                'contract_value' => $request->validated('contract_value'),
                'port_discharge_id' => Port::firstOrCreate(['name' => $request->validated('port_discharge')])->id,
                'port_destination_id' => Port::firstOrCreate(['name' => $request->validated('port_destination')])->id,
                'incoterm_id' => $request->validated('incoterm.id'),
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'payment_term_id' => PaymentTerm::firstOrCreate(['name' => $request->validated('payment_term')])->id,
                'shipment_schedule' => $request->validated('shipment_schedule'),
                'loading_requirement' => $request->validated('loading_requirement'),
                'seller_bank_id' => $sellerBank->id,
                'bl_instruction_id' => $billOfLadingInstruction->id,
                'note_id' => $note->id,
                'additional_conditions' => $request->validated('additional_conditions'),
            ]);

            $saleOrder->etas()->detach();

            foreach ($request->validated('ETA') as $eta) {
                $saleOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
            }

            if ($request->validated('documents')) {
                $saleOrder->documents()->detach();
                foreach ($request->validated('documents') as $document) {
                    $saleOrder->documents()->attach($document['id']);
                }
            }
        });

        return redirect()->back()->with('message', __('saleOrder.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, SaleOrder $saleOrder)
    {
        $saleOrder->etas()->detach();
        $saleOrder->documents()->detach();
        $saleOrder->delete();

        return redirect()->back()->with('message', __('saleOrder.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'land_transport_quotes_' . now() . '.xlsx';

        return Excel::download(new SaleOrderExport($request->input()), $fileName);
    }

    public function exportToWord(Request $request, SaleOrder $saleOrder)
    {
//        dd($saleOrder->toArray());

        $now = Carbon::now();

        $data = [
            'title' => 'sale_order',
            'today' => $now->format("d.m.Y"),
            'contractNumber' => $saleOrder->contract_number ?: "",
            'seller' => $saleOrder->seller ? $saleOrder->seller->name : "",
            'sellerBank' => $saleOrder->sallerBank ?: null,
            'buyer' => $saleOrder->buyer ? $saleOrder->buyer->name : "AUSWASTE RECYCLING PTY. LTD",
            'commodity' => $saleOrder->commodity ? $saleOrder->commodity->name : "",
            'origin' => $saleOrder->originCountry ? $saleOrder->originCountry->name : "",
            'unitMeasure' => $saleOrder->unitMeasure ? $saleOrder->unitMeasure->name: "",
            'quantity' => $saleOrder->quantity ?: "",
            'currency' => $saleOrder->currency ? $saleOrder->currency->code : "USD",
            'unitPrice' => $saleOrder->unit_price ?: "",
            'incoterm' => $saleOrder->incoterm ? $saleOrder->incoterm->code : "",
            'packing' => $saleOrder->packing ? $saleOrder->packing->name: "",
            'portDestination' => $saleOrder->portDestination ? $saleOrder->portDestination->name : "",
            'portDischarge' => $saleOrder->portDischarge ? $saleOrder->portDischarge->name : "",
            'payment' => $saleOrder->payment ?  $saleOrder->payment->name : "",
            'shipmentSchedule' => $saleOrder->shipment_schedule ?: "",
            'loading' => $saleOrder->loading ?: "",
            'paymentTerm' => $saleOrder->paymentTerm ? $saleOrder->paymentTerm->name : "",
            'container' => $saleOrder->container ? $saleOrder->container->name : "",
            'documents' => $saleOrder->documents,
            'blInstructions' => $saleOrder->blInstructions,
        ];

        $pdf = PDF::loadView('pdf.sale_order', $data);

        $fileNameHtml = '1' . $now->format('Y-m-d_H-i-s');

        $link = Storage::url("temp/pdf/$fileNameHtml.pdf");;

        Storage::put("temp/pdf/$fileNameHtml.pdf", $pdf->output());

        return response()->json(['link' => $link]);
    }
}
