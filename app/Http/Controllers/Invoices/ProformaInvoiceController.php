<?php

namespace App\Http\Controllers\Invoices;

use App\Exports\Excel\InvoiceExport;
use App\Exports\Excel\ProformaInvoiceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\ProformaInvoice\DeleteRequest;
use App\Http\Requests\Invoices\ProformaInvoice\SortRequest;
use App\Http\Requests\Invoices\ProformaInvoice\StoreRequest;
use App\Http\Requests\Invoices\ProformaInvoice\UpdateRequest;
use App\Models\Invoices\ProformaInvoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ProformaInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Invoices/ProformaInvoice/ProformaInvoiceView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $saleOrders = ProformaInvoice::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($saleOrders);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $proformaInvoice = ProformaInvoice::createFromRequest($request);
        $proformaInvoice->attachProducts($request);

        return redirect()->back()->with('message', __('proformaInvoice.created'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ProformaInvoice $proformaInvoice)
    {
        $proformaInvoice->updateFromRequest($request);
        $proformaInvoice->attachProducts($request);

        return redirect()->back()->with('message', __('proformaInvoice.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, ProformaInvoice $proformaInvoice)
    {
        $proformaInvoice->products()->delete();
        $proformaInvoice->delete();

        return redirect()->back()->with('message', __('proformaInvoice.deleted'));
    }

    public function exportToListExcel(Request $request)
    {
        $fileName = 'proforma_invoices_' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new ProformaInvoiceExport($request->input()), $fileName);
    }

    public function exportToPdf(Request $request, ProformaInvoice $proformaInvoice)
    {
        $invoiceType = $request->input('type');

        $now = Carbon::now();

        $fileNameHtml = "proforma_invoice_$proformaInvoice->export_declaration_number" . '_' . $now->format('Y-m-d_H-i-s');
        $filePath = "temp/pdf/$fileNameHtml.pdf";

        $data = [
            'invoiceTitle' => 'Proforma Invoice',
            'invoice' => $proformaInvoice,
            'invoiceType' => $invoiceType,
        ];

        $pdf = PDF::loadView('excel.invoice', $data);

        $link = Storage::url($filePath);

        Storage::put($filePath, $pdf->output());

        return response()->json(['link' => $link]);
    }

    public function exportToExcel(Request $request, ProformaInvoice $proformaInvoice)
    {
        $fileName= "proforma_invoice_$proformaInvoice->export_declaration_number" . '_' . Carbon::now()->format('Y-m-d_H-i-s');

        return Excel::download(new InvoiceExport($proformaInvoice, $request->input('type'),'Commercial Invoice'), "$fileName.xlsx");
    }

    public function preview(Request $request,ProformaInvoice $proformaInvoice)
    {
        $data = [
            'invoiceTitle' => 'Proforma Invoice',
            'invoice' => $proformaInvoice,
        ];

        $view = view('excel.invoice', $data)->render();

        return response()->json(['view' => $view]);

    }
}
