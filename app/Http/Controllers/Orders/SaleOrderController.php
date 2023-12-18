<?php

namespace App\Http\Controllers\Orders;

use App\Exports\Excel\SaleOrderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Orders\SalerOrder\SortRequest;
use App\Http\Requests\SaleOrder\DeleteQualityPhotoRequest;
use App\Http\Requests\SaleOrder\DeleteRequest;
use App\Http\Requests\SaleOrder\StoreRequest;
use App\Http\Requests\SaleOrder\UpdateRequest;
use App\Models\Attachment;
use App\Models\BillOfLadingInstruction;
use App\Models\Commodity;
use App\Models\Container;
use App\Models\EstimatedTimeAccomplishment;
use App\Models\Incoterm;
use App\Models\Note;
use App\Models\Packing;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\Port;
use App\Models\Preffixes\LoadingPrefix;
use App\Models\Preffixes\ShipmentSchedulePrefix;
use App\Models\SaleOrder;
use App\Models\SellerBank;
use App\Models\TypeOfCommodity;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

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
    public function store(StoreRequest $request, Attachment $attachment)
    {
        DB::transaction(function () use ($request, $attachment) {
            $loadingPrefix = $request->validated('loading_prefix');
            $shipmentSchedulePrefix = $request->validated('shipment_schedule_prefix');

            $blInstruction = BillOfLadingInstruction::firstOrCreate($request);

            $saleOrder = SaleOrder::create([
                'title' => $request->validated('title'),
                'contract_number' => $request->validated('contract_number'),
                'contract_date' => $request->validated('contract_date'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'type_of_commodity_id' => TypeOfCommodity::firstOrCreate(['name' => $request->validated('type_of_commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'container_id' => Container::firstOrCreate(['name' => $request->validated('container')])->id,
                'containers_quantity' => $request->validated('containers_quantity'),
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'contract_value' => $request->validated('contract_value'),
                'port_destination_id' => $request->validated('port_destination.id') ?: null,
                'port_loading_id' => $request->validated('port_loading.id') ?: null,
                'incoterm_id' => Incoterm::firstOrCreate(['title' => $request->validated('incoterm')])->id,
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'shipment_schedule' => $request->validated('shipment_schedule'),
                'shipment_schedule_prefix' =>
                    $shipmentSchedulePrefix ? ShipmentSchedulePrefix::firstOrCreate([
                        'title' => $shipmentSchedulePrefix])->title : null,
                'loading_requirement' => $request->validated('loading_requirement'),
                'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate(['title' => $loadingPrefix])->title : null,
                'seller_bank_id' => SellerBank::firstOrCreate($request->validated('seller_bank'))->id,
                'bl_instruction_id' => $blInstruction ? $blInstruction->id : null,
                'note_id' => $request->validated('note.other_note') ? Note::create(['other_note' => $request->validated('note.other_note')])->id : null,
                'additional_conditions' => $request->validated('additional_conditions'),
            ]);

            if ($request->validated('ETA')) {
                foreach ($request->validated('ETA') as $eta) {
                    $saleOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
                }
            }

            if ($request->filled('payment_terms')) {
                foreach ($request->validated('payment_terms') as $paymentTerm) {
                    $saleOrder->paymentTerms()->attach(PaymentTerm::firstOrCreate(['name' => $paymentTerm])->id);
                }
            }

            if ($request->validated('contract_terms')) {
                foreach ($request->validated('contract_terms') as $contractTerms) {
                    $saleOrder->contractTerms()->attach($contractTerms['id']);
                }
            }

            if ($request->validated('other_terms')) {
                foreach ($request->validated('other_terms') as $otherTerm) {
                    $saleOrder->otherTerms()->attach($otherTerm['id']);
                }
            }

            if ($request->validated('documents')) {
                foreach ($request->validated('documents') as $document) {
                    $saleOrder->documents()->attach($document['id']);
                }
            }

            if ($request->validated('clone_id')) {
                $attachment->cloneQualityPhotos($saleOrder, $request->validated('clone_id'));
            } else {
                $attachment->storeQualityPhotos($request->file('quality_photos'), $saleOrder,);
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
    public function update(UpdateRequest $request, SaleOrder $saleOrder, Attachment $attachment)
    {
        DB::transaction(function () use ($request, $saleOrder, $attachment) {
            $loadingPrefix = $request->validated('loading_prefix');
            $shipmentSchedulePrefix = $request->validated('shipment_schedule_prefix');

            $sellerBank = SellerBank::find($request->validated('seller_bank.id'));
            $sellerBank->update($request->validated('seller_bank'));
            $sellerBank->save();

            $billOfLadingInstruction = BillOfLadingInstruction::firstOrCreate($request);

            $note = null;

            if ($request->has('note.id')) {
                $note = Note::find($request->validated('note.id'));
                $note->update(['other_note' => $request->validated('note.other_note')]);
                $note->save();
            }

            $saleOrder->update([
                'title' => $request->validated('title'),
                'contract_number' => $request->validated('contract_number'),
                'contract_date' => $request->validated('contract_date'),
                'buyer_id' => $request->validated('buyer.id'),
                'seller_id' => $request->validated('seller.id'),
                'commodity_id' => Commodity::firstOrCreate(['name' => $request->validated('commodity')])->id,
                'type_of_commodity_id' => TypeOfCommodity::firstOrCreate(['name' => $request->validated('type_of_commodity')])->id,
                'quantity' => $request->validated('quantity'),
                'quantity_tolerance' => $request->validated('quantity_tolerance'),
                'container_id' => Container::firstOrCreate(['name' => $request->validated('container')])->id,
                'containers_quantity' => $request->validated('containers_quantity'),
                'unit_price' => $request->validated('unit_price'),
                'currency_id' => $request->validated('currency.id'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'contract_value' => $request->validated('contract_value'),
                'port_destination_id' => $request->validated('port_destination.id') ?: null,
                'port_loading_id' => $request->validated('port_loading.id') ?: null,
                'incoterm_id' => Incoterm::firstOrCreate(['title' => $request->validated('incoterm')])->id,
                'packing_id' => Packing::firstOrCreate(['name' => $request->validated('packing')])->id,
                'payment_id' => Payment::firstOrCreate(['name' => $request->validated('payment')])->id,
                'shipment_schedule' => $request->validated('shipment_schedule'),
                'shipment_schedule_prefix' =>
                    $shipmentSchedulePrefix ? ShipmentSchedulePrefix::firstOrCreate([
                        'title' => $shipmentSchedulePrefix])->title : null,
                'loading_requirement' => $request->validated('loading_requirement'),
                'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate([
                    'title' => $loadingPrefix])->title : null,
                'seller_bank_id' => $sellerBank->id,
                'bl_instruction_id' => $billOfLadingInstruction ? $billOfLadingInstruction->id : null,
                'note_id' => $note ? $note->id : null,
                'additional_conditions' => $request->validated('additional_conditions'),
            ]);

            $saleOrder->etas()->detach();
            $saleOrder->paymentTerms()->detach();
            $saleOrder->contractTerms()->detach();
            $saleOrder->otherTerms()->detach();
            $saleOrder->documents()->detach();


            if ($request->validated('ETA')) {
                foreach ($request->validated('ETA') as $eta) {
                    $saleOrder->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
                }
            }

            if ($request->filled('payment_terms')) {
                foreach ($request->validated('payment_terms') as $paymentTerm) {
                    $saleOrder->paymentTerms()->attach(PaymentTerm::firstOrCreate(['name' => $paymentTerm])->id);
                }
            }

            if ($request->validated('contract_terms')) {
                foreach ($request->validated('contract_terms') as $contractTerms) {
                    $saleOrder->contractTerms()->attach($contractTerms['id']);
                }
            }

            if ($request->validated('other_terms')) {
                foreach ($request->validated('other_terms') as $otherTerm) {
                    $saleOrder->otherTerms()->attach($otherTerm['id']);
                }
            }

            if ($request->validated('documents')) {
                foreach ($request->validated('documents') as $document) {
                    $saleOrder->documents()->attach($document['id']);
                }
            }

            if ($request->validated('quality_photos')) {
                $attachment->storeQualityPhotos($request->file('quality_photos'), $saleOrder);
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
        $saleOrder->paymentTerms()->detach();
        $saleOrder->contractTerms()->detach();
        $saleOrder->otherTerms()->detach();
        $saleOrder->documents()->detach();

        Storage::deleteDirectory("attachments/sale_order/quality_photos/$saleOrder->id");

        $saleOrder->delete();

        return redirect()->back()->with('message', __('saleOrder.deleted'));
    }

    public function deleteQualityPhoto(DeleteQualityPhotoRequest $request, SaleOrder $saleOrder)
    {
        $url = $request->validated('file_name');

        $filePath = str_replace("storage/", "", $url);

        $photos = $saleOrder->quality_photos;

        if ($photos) {
            foreach ($photos as $key => $photo) {
                if ($photo === $url && Storage::exists($filePath)) {
                    Storage::delete($filePath);
                    unset($photos[$key]);
                }
            }
        }

        $saleOrder->quality_photos = $photos;
        $saleOrder->save();

        return redirect()->back()->with('message', __('saleOrder.deleted_quality_photo'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'land_transport_quotes_' . now() . '.xlsx';

        return Excel::download(new SaleOrderExport($request->input()), $fileName);
    }

    public function exportToPdf(Request $request, SaleOrder $saleOrder)
    {
        $now = Carbon::now();
        $date = Carbon::create($saleOrder->created_at);

        $fileNameHtml = "SO_$saleOrder->contract_number" . '_' . $now->format('Y-m-d_H-i-s');
        $filePath = "temp/pdf/$fileNameHtml.pdf";

        $shipmentSchedule = $saleOrder->shipment_schedule ? Carbon::create($saleOrder->shipment_schedule) : null;

        // added prefix
        if ($shipmentSchedule && $shipmentSchedule->day == 1) {
            $shipmentSchedule = strtoupper($shipmentSchedule->format('M Y'));
        } else if ($shipmentSchedule) {
            $shipmentSchedule = strtoupper($shipmentSchedule->format('j M Y'));
        }

        $deposits = [];

        if ($saleOrder->payment) {
            $regex = '/(\d+)/';

            if (preg_match_all($regex, $saleOrder->payment->name, $matches)) {
                $deposits = array_map('intval', $matches[0]);
            }
        }

        $data = [
            'title' => $fileNameHtml,
            'saleOrderTitle' => $saleOrder->title ?: null,
            'date' => $date->format("d F Y"),
            'contractNumber' => $saleOrder->contract_number ?: "",
            'contractDate' => $saleOrder->contract_date ?: "",
            'seller' => $saleOrder->seller ?: null,
            'buyer' => $saleOrder->buyer ?: null,
            'sellerBank' => $saleOrder->sellerBank ?: null,
            'commodity' => $saleOrder->commodity ? $saleOrder->commodity->name : "",
            'typeOfCommodity' => $saleOrder->typeOfCommodity ? $saleOrder->typeOfCommodity->name : "",
            'origin' => $saleOrder->originCountry ? $saleOrder->originCountry->name : "",
            'unitMeasure' => $saleOrder->unitMeasure ? $saleOrder->unitMeasure->name : "",
            'quantity' => $saleOrder->quantity ?: "",
            'quantityTorelance' => $saleOrder->quantity_tolerance ?: "",
            'currency' => $saleOrder->currency ? $saleOrder->currency->code : "USD",
            'unitPrice' => $saleOrder->unit_price ?: "",
            'incoterm' => $saleOrder->incoterm ? $saleOrder->incoterm->code : "",
            'packing' => $saleOrder->packing ? $saleOrder->packing->name : "",
            'portDestination' => $saleOrder->portDestination ? $saleOrder->portDestination->name : "",
            'portLoading' => $saleOrder->portLoading ? $saleOrder->portLoading->name : "",
            'portLoadingCountry' => $saleOrder->portLoading ? strtoupper($saleOrder->portLoading->country->name) : "",
            'portDestinationCountry' => $saleOrder->portDestination ? strtoupper($saleOrder->portDestination->country->name) : "",
            'payment' => $saleOrder->payment ? $saleOrder->payment->name : "",
            'deposits' => $deposits,
            'contractValue' => $saleOrder->contract_value,
            'shipmentSchedule' => $shipmentSchedule,
            'shipmentSchedulePrefix' => $saleOrder->shipment_schedule_prefix,
            'loading' => $saleOrder->loading_requirement ?: "",
            'loadingPrefix' => $saleOrder->loading_prefix ?: "",
            'paymentTerms' => $saleOrder->paymentTerms->isEmpty() ? null : $saleOrder->paymentTerms,
            'container' => $saleOrder->container ? $saleOrder->container->name : "",
            'numberOfContainers' => $saleOrder->containers_quantity ?: "",
            'documents' => $saleOrder->documents,
            'blInstructions' => $saleOrder->blInstructions,
            'additionalConditions' => $saleOrder->additional_conditions,
            'qualityPhotos' => $saleOrder->quality_photos,
            'etas' => $saleOrder->etas,
            'otherTerms' => $saleOrder->otherTerms,
            'contractTerms' => $saleOrder->contractTerms ?: null,
        ];

        $pdf = PDF::loadView('pdf.sale_order', $data);

        $link = Storage::url($filePath);

        Storage::put($filePath, $pdf->output());

        return response()->json(['link' => $link]);
    }
}
