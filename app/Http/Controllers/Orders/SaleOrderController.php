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
use App\Models\Preffixes\LoadingPrefix;
use App\Models\Preffixes\ShipmentSchedulePrefix;
use App\Models\SaleOrder;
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
        return Inertia::render('Tabs/Orders/SaleOrder/SaleOrderView');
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
            $saleOrder = SaleOrder::createFromRequest($request);

            $saleOrder->createSaleOrderProduct($request->validated('sale_order_products'));

            $saleOrder->contractTerms()->attach($request->validated('contract_terms'));
            $saleOrder->otherTerms()->attach($request->validated('other_terms'));
            $saleOrder->documents()->attach($request->validated('documents'));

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
            $saleOrder->updateFromRequest($request);

            $saleOrder->contractTerms()->sync($request->validated('contract_terms'));
            $saleOrder->otherTerms()->sync($request->validated('other_terms'));
            $saleOrder->documents()->sync($request->validated('documents'));


            $saleOrder->etas()->detach();
            $saleOrder->paymentTerms()->detach();

            if ($request->validated('ETA')) {
                foreach ($request->validated('ETA') as $eta) {
                    $saleOrder->etas()->sync(EstimatedTimeAccomplishment::create($eta)->id);
                }
            }

            if ($request->filled('payment_terms')) {
                foreach ($request->validated('payment_terms') as $paymentTerm) {
                    $saleOrder->paymentTerms()->attach(PaymentTerm::firstOrCreate(['name' => $paymentTerm])->id);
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
        DB::transaction(function () use ($request, $saleOrder) {
            $saleOrder->etas()->detach();
            $saleOrder->paymentTerms()->detach();
            $saleOrder->contractTerms()->detach();
            $saleOrder->otherTerms()->detach();
            $saleOrder->documents()->detach();

            Storage::deleteDirectory("attachments/sale_order/quality_photos/$saleOrder->id");

            $saleOrder->delete();
        });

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
        $fileName = 'sale_orders_' . now() . '.xlsx';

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
