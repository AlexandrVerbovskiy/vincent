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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

//        dd($saleOrder->blInstructions->contractTerms->toArray() );

        $phpWord = new PhpWord();
        $today = date("d.m.Y");
        $section = $phpWord->addSection();

        $headerStyle = ['bold' => true, 'size' => 24, 'name' => 'Arial'];
        $detailsBoldStyle = ['bold' => true, 'size' => 12, 'name' => 'Arial'];
        $detailsStyle = ['size' => 12, 'name' => 'Arial'];
        $detailsCenteredStyle = ['size' => 12, 'name' => 'Arial', 'align' => Jc::CENTER];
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
        $sellerName = $saleOrder->seller->name ?: "AUSWASTE RECYCLING PTY. LTD";
        $buyerName = $saleOrder->buyer->name ?: "";
        $comodity = $saleOrder->commodity->name ?: "";
        $contractNumber = $saleOrder->contract_number ?: "";
        $unitMeasure = $saleOrder->unitMeasure->name ?: "";
        $quantity = $saleOrder->quantity ?: "";
        $currency = $saleOrder->currency->code ?: "USD";
        $price = $saleOrder->unit_price ?: "";
        $incoterm = $saleOrder->incoterm->title ?: "";
        $portDestination = $saleOrder->portDestination->name ?: "";
        $portDischarge = $saleOrder->portDischarge->name ?: "";
        $packing = $saleOrder->packing->name ?: "";
        $payment = $saleOrder->payment->name ?: "";
        $paymentTerm = $saleOrder->paymentTerm->name ?: "";
        $shipmentSchedule = $saleOrder->shipment_schedule ?: "";
        $loading = $saleOrder->loading_requirement ?: "";
        $titleBank = $saleOrder->sellerBank->title ?: "";
        $nameBank = $saleOrder->sellerBank->bank_name ?: "";
        $accNumBank = $saleOrder->sellerBank->account_number ?: "";
        $swiftCodeBank = $saleOrder->sellerBank->swift_code ?: "";
        $addressBank = $saleOrder->sellerBank->address ?: "";
        $blInstructionsShipper = $saleOrder->blInstructions->shipper ? $saleOrder->blInstructions->shipper->name : "";
        $blInstructionsConsignee = $saleOrder->blInstructions->consignee ? $saleOrder->blInstructions->consignee->name : "";
        $blInstructionsNotifyParty = $saleOrder->blInstructions->notify_party ? $saleOrder->blInstructions->notify_party->name : "";
        $blInstructionsDescription = $saleOrder->blInstructions ? $saleOrder->blInstructions->description : "";
        $blInstructionsHSCode = $saleOrder->blInstructions ? $saleOrder->blInstructions->hs_code : "";
        $blInstructionsContractTerms = $saleOrder->blInstructions->contractTerms ? $saleOrder->blInstructions->contractTerms : null;
        $section->addText('AUSWASTE RECYCLING PTY. LTD.', $headerStyle, ['align' => Jc::CENTER]);
        $section->addText('ABN: 18 102 521 460', $detailsBoldStyle, ['align' => Jc::CENTER]);
        $section->addText('Suite 1, 88 McCullough Street, Sunnybank, Queensland 4109, AUSTRALIA', $detailsBoldStyle, ['align' => Jc::CENTER]);
        $section->addText('P: 61 7 3345 1288', $detailsBoldStyle, ['align' => Jc::END]);
        $section->addText('F: 61 7 3344 1288', $detailsBoldStyle, ['align' => Jc::END]);
        $section->addText('operation@auswaste.com.au', $detailsBoldStyle, ['align' => Jc::END]);
        $section->addTextBreak();
        $section->addLine(['weight' => 1, 'width' => 450, 'height' => 0]);
        $section->addTextBreak();
        $section->addText("CONTRACT NO.: $contractNumber", $detailsBoldStyle, ['align' => Jc::END]);
        $section->addText("DATE: $today", $detailsStyle, ['align' => Jc::END]);
        $section->addTextBreak(3);
        $table = $section->addTable($tableStyle);
        $cell = $table->addRow()->addCell(5000);
        $cell->addText('Buyer 买方:', $detailsStyle);
        $cell->addText($buyerName, $detailsBoldStyle);
        $cell = $table->addCell(5000);
        $cell->addText('Seller 卖方: ', $detailsStyle);
        $cell->addText($sellerName, $detailsBoldStyle);
        $section->addTextBreak();
        $section->addText("We, $sellerName, confirm that we are ready, willing and able to sell $comodity to
$buyerName under the following terms and conditions:", $detailsStyle);
        $section->addText("• Commodity 商品名称: $comodity", $detailsStyle);
        $section->addText("• Quantity 数量: $quantity $unitMeasure", $detailsStyle);
        $section->addText("• Unit price 单价: $currency $price/$unitMeasure;" . $incoterm . " - " . $portDestination, $detailsStyle);
        $section->addText("• Port of Discharge 目的港: " . $portDischarge, $detailsStyle);
        $section->addText("• Packing 包装: " . $packing, $detailsStyle);
        $section->addText("• Payment 付款条款: " . $payment, $detailsStyle);
        $section->addText("• Payment terms: " . $paymentTerm, $detailsStyle);
        $section->addText("• Shipment schedule 装运期: " . $shipmentSchedule, $detailsStyle);
        $section->addText("• Loading 装柜要求: " . $loading . " " . $unitMeasure . "  per 40'FT. HQ", $detailsStyle);
        $section->addTextBreak();
        $section->addText("Other Terms:", $detailsStyle);
        $section->addTextBreak();

        if ($saleOrder->documents) {
            $section->addText('• Documents 文档要求:', $detailsStyle);
            foreach ($saleOrder->documents as $key => $document) {
                $index = $key + 1;
                $section->addText("          ($index) $document->name", $detailsStyle);
            }
        }

        $section->addTextBreak();
        $section->addText('• Sellers BANK DETAILS 银行资料:', $detailsStyle);
        $section->addText($titleBank, $detailsBoldStyle);
        $section->addTextBreak();
        $section->addText($nameBank, $detailsStyle);
        $section->addTextBreak();
        $section->addText("$currency A/C NO.: " . $accNumBank, $detailsStyle);
        $section->addText("SWIFT CODE: " . $swiftCodeBank, $detailsStyle);
        $section->addText($nameBank . ", " . $addressBank, $detailsStyle);
        $section->addText('• B/L INSTRUCTIOIN 提单要求:', $detailsStyle);
        $section->addTextBreak();
        $section->addText('Shipper: ' . $blInstructionsShipper, $detailsStyle);
        $section->addTextBreak();
        $section->addText('CONSIGNEE and Notify party:: ' . $blInstructionsConsignee . ", " . $blInstructionsNotifyParty, $detailsStyle);
        $section->addTextBreak();
        $section->addText('BL DESCRIPTION: ' . $blInstructionsDescription, $detailsStyle);
        $section->addText('HS CODE: ' . $blInstructionsHSCode, $detailsStyle);
        $section->addTextBreak(2);

        if ($blInstructionsContractTerms) {
            foreach ($blInstructionsContractTerms as $key => $item) {
                $section->addText("• $item->term", $detailsStyle);
                if ($key == 0) {
                    $section->addText('合同交货形式：双方确认为 ' . $incoterm . ", " . $portDestination . ' 交货条款，货物
在抵达目的港后一切风险转移至买方； 如因买方进口许可证或其他清关问题产生的额外费用，
卖方概不负责。', $detailsStyle);
                }
            }
        }
        $section->addTextBreak(3);

        $table = $section->addTable(['leftFromText' => 1000]);

        $row = $table->addRow();
        $cell1 = $row->addCell(6000, $cellStyle);
        $cell1->addText("THE BUYER", $detailsCenteredStyle, $paragraphStyle);
        $cell2 = $row->addCell(6000, $cellStyle);
        $cell2->addText("THE SELLER", $detailsCenteredStyle, $paragraphStyle);

        for ($i = 0; $i < 3; $i++) {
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

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');

        $tempFileName = tempnam(sys_get_temp_dir(), 'AUSWASTE_RECYCLING') . '.docx';

        $objWriter->save($tempFileName);

        return response()->download($tempFileName, "AUSWASTE_RECYCLING_SALE_ORDER_$saleOrder->id.docx")->deleteFileAfterSend(true);
    }
}
