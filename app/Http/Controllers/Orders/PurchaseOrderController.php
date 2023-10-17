<?php

namespace App\Http\Controllers\Orders;

use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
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
use App\Models\Note;
use App\Models\Packing;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\Port;
use App\Models\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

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
    public function get(SortRequest $request)
    {
        $saleOrders = PurchaseOrder::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($saleOrders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $noteId = null;

        if ($request->validated('note.other_note')) {
            $noteId = Note::create(['other_note' => $request->validated('note.other_note')])->id;
        }

        DB::transaction(function () use ($request, $noteId) {
            $purchaseOrder = PurchaseOrder::create([
                'heading' => $request->validated('heading'),
                'po_number' => $request->validated('po_number'),
                'contract_date' => $request->validated('contract_date'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'total_value' => $request->validated('total_value'),
                'contract_value' => $request->validated('contract_value'),
                'port_loading_id' => Port::firstOrCreate(['name' => $request->validated('port_loading')])->id,
                'loading' => $request->validated('loading'),
                'origin_country_id' => Country::find($request->validated('origin_country.id'))->id,
                'incoterm_id' => $request->validated('incoterm.id'),
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'payment_term_id' => PaymentTerm::firstOrCreate(['name' => $request->validated('payment_term')])->id,
                'shipment_schedule' => $request->validated('shipment_schedule'),
                'loading_requirement' => $request->validated('loading_requirement'),
                'note_id' => $noteId,
            ]);

            foreach ($request->validated('ETA') as $eta) {
                $purchaseOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
            }

            if ($request->validated('contract_terms')) {
                foreach ($request->validated('contract_terms') as $contractTerm) {
                    $purchaseOrder->contractTerms()->attach($contractTerm['id']);
                }
            }

            Attachment::store($request->file('attachments'), 'purchase_order', $purchaseOrder->id);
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
    public function update(UpdateRequest $request, PurchaseOrder $purchaseOrder)
    {
        DB::transaction(function () use ($request, $purchaseOrder) {
            $noteID = null;

            if ($request->validated('note.id')) {
                $note = Note::find($request->validated('note.id'));
                $note->update(['other_note' => $request->validated('note.other_note')]);
                $note->save();
                $noteID = $note->id;
            } else if ($request->validated('note.other_note')) {
                $noteID = Note::create(['other_note' => $request->validated('note.other_note')])->id;
            }

            $purchaseOrder->contractTerms()->detach();
            foreach ($request->validated('contract_terms') as $contractTerm) {
                $purchaseOrder->contractTerms()->attach($contractTerm['id']);
            }

            $purchaseOrder = PurchaseOrder::create([
                'heading' => $request->validated('heading'),
                'po_number' => $request->validated('po_number'),
                'contract_date' => $request->validated('contract_date'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'total_value' => $request->validated('total_value'),
                'contract_value' => $request->validated('contract_value'),
                'port_loading_id' => Port::firstOrCreate(['name' => $request->validated('port_loading')])->id,
                'loading' => $request->validated('loading'),
                'origin_country_id' => Country::find($request->validated('origin_country.id'))->id,
                'incoterm_id' => $request->validated('incoterm.id'),
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'payment_term_id' => PaymentTerm::firstOrCreate(['name' => $request->validated('payment_term')])->id,
                'shipment_schedule' => $request->validated('shipment_schedule'),
                'loading_requirement' => $request->validated('loading_requirement'),
                'note_id' => $noteID,
            ]);

            $purchaseOrder->etas()->detach();

            foreach ($request->validated('ETA') as $eta) {
                $purchaseOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
            }

            if ($request->validated('contract_terms')) {
                foreach ($request->validated('contract_terms') as $contractTerm) {
                    $purchaseOrder->contractTerms()->attach($contractTerm['id']);
                }
            }

            Attachment::store($request->file('attachments'), 'purchase_order', $purchaseOrder->id);
        });

        return redirect()->back()->with('message', __('purchaseOrder.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->etas()->detach();
        $purchaseOrder->delete();

        return redirect()->back()->with('message', __('purchaseOrder.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'purchase_orders_' . now() . '.xlsx';

        return Excel::download(new PurchaseOrderExport($request->input()), $fileName);
    }

    public function exportToWord(Request $request, PurchaseOrder $purchaseOrder)
    {

//        dd($purchaseOrder->contractTerms->toArray());

        $phpWord = new PhpWord();
        $today = date("d.m.Y");
        $section = $phpWord->addSection();

        $headerStyle = ['bold' => true, 'size' => 20];
        $detailsBoldStyle = ['bold' => true, 'size' => 12];
        $detailsStyle = ['size' => 12];
        $detailsCenteredStyle = ['size' => 12, 'align' => Jc::CENTER];
        $tableStyle = [
            'borderColor' => '000000',
            'borderSize' => 6,
            'cellMargin' => 50,
            'align' => Jc::CENTER
        ];
        $paragraphStyle = [
            'alignment' => Jc::CENTER
        ];
        $cellStyle = ['valign' => 'center'];
        $sellerName = $purchaseOrder->seller->name ?: "";
        $poNumber = $purchaseOrder->po_number ?: "";
        $buyerName = $purchaseOrder->buyer->name ?: "AUSWASTE RECYCLING PTY. LTD";
        $origin = $purchaseOrder->originCountry->name ?: "";
        $comodity = $purchaseOrder->commodity->name ?: "";
        $unitMeasure = $purchaseOrder->unitMeasure->name ?: "";
        $quantity = $purchaseOrder->quantity ?: "";
        $currency = $purchaseOrder->currency->code ?: "USD";
        $price = $purchaseOrder->unit_price ?: "";
        $incoterm = $purchaseOrder->incoterm ? $purchaseOrder->incoterm->code : "";
        $portLoading = $purchaseOrder->portLoading->name ?: "";
        $packing = $purchaseOrder->packing->name ?: "";
        $payment = $purchaseOrder->payment->name ?: "";
        $shipmentSchedule = $purchaseOrder->latest_date_shipment ?: "";
        $loading = $purchaseOrder->loading ?: "";
        $contactTerms = $purchaseOrder->contractTerms ?: [];

        $section->addText('AUSWASTE RECYCLING PTY. LTD.', $headerStyle, ['align' => Jc::CENTER]);
        $section->addText('ABN: 18 102 521 460', $detailsBoldStyle, ['align' => Jc::CENTER]);
        $section->addText('Suite 1, 88 McCullough Street, Sunnybank, Queensland 4109, AUSTRALIA', $detailsBoldStyle, ['align' => Jc::CENTER]);
        $section->addText('P: 61 7 3345 1288', $detailsBoldStyle, ['align' => Jc::END]);
        $section->addText('F: 61 7 3344 1288', $detailsBoldStyle, ['align' => Jc::END]);
        $section->addText('operation@auswaste.com.au', $detailsBoldStyle, ['align' => Jc::END]);
        $section->addLine(['weight' => 1, 'width' => 450, 'height' => 0]);
        $section->addTextBreak();
        $section->addText("CONTRACT", $detailsBoldStyle, ['align' => Jc::CENTER]);
        $section->addText($poNumber, $detailsBoldStyle, ['align' => Jc::END]);
        $section->addText($today, $detailsBoldStyle, ['align' => Jc::END]);
        $table = $section->addTable($tableStyle);
        $cell = $table->addRow()->addCell(5000);
        $cell->addText('Buyer:', $detailsStyle);
        $cell->addText($buyerName, $detailsBoldStyle);
        $cell = $table->addCell(5000);
        $cell->addText('Seller: ', $detailsStyle);
        $cell->addText($sellerName, $detailsBoldStyle);
        $section->addTextBreak();
        $section->addText("We, $buyerName, confirm that we are ready, willing and able to buy $comodity from
$sellerName under the following terms and conditions:", $detailsStyle);
        $section->addTextBreak();
        $section->addText("• Commodity: $comodity", $detailsStyle);
        $section->addText("• Quantity: $quantity $unitMeasure", $detailsStyle);
        $section->addText("• ORIGIN: $origin", $detailsStyle);
        $section->addText("• Unit price and value: $currency $price/$unitMeasure;", $detailsStyle);
        $section->addText("• Packing: " . $packing, $detailsStyle);
        $section->addText("• Payment: " . $payment, $detailsStyle);
        $section->addText("• Port of Loading: " . $portLoading, $detailsStyle);
        $section->addText("• Latest date of shipment:: " . $shipmentSchedule, $detailsStyle);
        $section->addText("• Loading: " . $loading . " " . $unitMeasure . "  per 40'FT. HQ", $detailsStyle);
        $section->addTextBreak();

        $section->addText("Other Terms:", $detailsStyle);
        foreach ($contactTerms as $contractTerm) {
            $section->addText("• $contractTerm->term", $detailsStyle);
        }
        $section->addTextBreak(2);

        $table = $section->addTable(['leftFromText' => 1000]);

        $row = $table->addRow();
        $cell1 = $row->addCell(6000, $cellStyle);
        $cell1->addText("THE BUYER", $detailsCenteredStyle, $paragraphStyle);
        $cell2 = $row->addCell(6000, $cellStyle);
        $cell2->addText("THE SELLER", $detailsCenteredStyle, $paragraphStyle);

        for ($i = 0; $i < 7; $i++) {
            $row = $table->addRow();
            $cell1 = $row->addCell(6000, $cellStyle);
            $cell1->addText("", $detailsCenteredStyle);
            $cell2 = $row->addCell(6000, $cellStyle);
            $cell2->addText("", $detailsCenteredStyle);
        }

        $row = $table->addRow();
        $cell1 = $row->addCell(6000, $cellStyle);
        $cell1->addText($buyerName, $detailsCenteredStyle, $paragraphStyle);
        $cell2 = $row->addCell(6000, $cellStyle);
        $cell2->addText($sellerName, $detailsCenteredStyle, $paragraphStyle);
        $section->addTextBreak();
        $section->addText('Please sign with stamp and return one copy of this contract to operation@auswaste.com.au.', ["bold" => true, 'size' => 11, 'name' => 'Ink Free', 'align' => Jc::CENTER]);

        $now = Carbon::now();

        $dateString = $now->format('Y-m-d_H-i-s');

        $fileNameHtml = "purchase_order_" . $dateString;

        $writer = IOFactory::createWriter($phpWord, 'HTML');
//        dd(Storage::path("temp/html/$fileNameHtml.html"));

        if(!Storage::exists('temp/html')){
            Storage::makeDirectory('temp/html');
        }

        $writer->save(Storage::path("temp/html/$fileNameHtml.html"));

        $html = Storage::get("temp/html/$fileNameHtml.html");

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true); // Enable HTML5 parsing
        $options->set('isPhpEnabled', true); // Enable PHP code in HTML
        $options->set('isFontSubsettingEnabled', true);

        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        Storage::put("temp/pdf/$fileNameHtml.pdf", $dompdf->output());

        $url = Storage::url("temp/pdf/$fileNameHtml.pdf");

        dd($url);


    }
}
