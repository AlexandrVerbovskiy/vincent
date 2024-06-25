<?php

namespace App\Http\Controllers\Invoices;

use App\Exports\Excel\InvoiceExport;
use App\Exports\Excel\CommercialInvoiceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\CommercialInvoice\DeleteCertificateRequest;
use App\Http\Requests\Invoices\CommercialInvoice\DeleteRequest;
use App\Http\Requests\Invoices\CommercialInvoice\GenereteCertificateRequest;
use App\Http\Requests\Invoices\CommercialInvoice\GetCertificatesRequest;
use App\Http\Requests\Invoices\CommercialInvoice\SortRequest;
use App\Http\Requests\Invoices\CommercialInvoice\StoreRequest;
use App\Http\Requests\Invoices\CommercialInvoice\UpdateRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\CommercialInvoiceCertificate;
use App\Models\Invoices\CommercialInvoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class CommercialInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Invoices/CommercialInvoice/CommercialInvoiceView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $saleOrders = CommercialInvoice::getAllWithFilter($request->validated())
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
        $commercialInvoice = CommercialInvoice::create($request->validated());
        $commercialInvoice->attachProducts($request);

        return redirect()->back()->with('message', __('commercialInvoice.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(CommercialInvoice $commercialInvoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CommercialInvoice $commercialInvoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, CommercialInvoice $commercialInvoice)
    {
        $commercialInvoice->update($request->validated());
        $commercialInvoice->attachProducts($request);

        return redirect()->back()->with('message', __('commercialInvoice.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, CommercialInvoice $commercialInvoice)
    {
        $commercialInvoice->products()->delete();
        $commercialInvoice->delete();

        return redirect()->back()->with('message', __('commercialInvoice.deleted'));
    }

    public function exportToListExcel(Request $request)
    {
        $fileName = 'commercial_invoices_' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new CommercialInvoiceExport($request->input()), $fileName);
    }

    public function exportToPdf(Request $request, CommercialInvoice $commercialInvoice)
    {
        $now = Carbon::now();

        $fileNameHtml = "commercial_invoice_$commercialInvoice->export_declaration_number" . '_' . $now->format('Y-m-d_H-i-s');
        $filePath = "temp/pdf/$fileNameHtml.pdf";

        $data = [
            'invoiceTitle' => 'Commercial Invoice',
            'invoice' => $commercialInvoice,
        ];

        $pdf = PDF::loadView('excel.invoice', $data);

        $link = Storage::url($filePath);

        Storage::put($filePath, $pdf->output());

        return response()->json(['link' => $link]);
    }

    public function exportToExcel(Request $request, CommercialInvoice $commercialInvoice)
    {
        $fileName = "commercial_invoice_$commercialInvoice->export_declaration_number" . '_' . Carbon::now()->format('Y-m-d_H-i-s');

        return Excel::download(new InvoiceExport($commercialInvoice, 'Commercial Invoice'), "$fileName.xlsx");
    }

    public function generateCertificates(GenereteCertificateRequest $request, CommercialInvoice $commercialInvoice)
    {
        $certificateIds = $request->validated('certificate_ids');

        $filteredCertificateIds = array_map(function($item) {
            return $item ?? [];
        }, $certificateIds);

        $mergedCertificateIds = array_merge(...$filteredCertificateIds);

        foreach ($mergedCertificateIds as $baseCertificateId) {
            $certificate = BaseCertificate::find($baseCertificateId);

            BaseCertificate::makeCertificateFromModel($commercialInvoice, $certificate);
        }

        return redirect()->back()->with('data', $commercialInvoice->certificates);
    }

    public function deleteCertificate(DeleteCertificateRequest $request, CommercialInvoiceCertificate $commercialInvoiceCertificate)
    {
        $pdfPath = 'commercial_invoices/pdf/certificates/' . basename($commercialInvoiceCertificate->pdf_url);
        $docxPath = 'commercial_invoices/docx/certificates/' . basename($commercialInvoiceCertificate->docx_url);

        Storage::disk('public')->delete($pdfPath);
        Storage::disk('public')->delete($docxPath);

        $commercialInvoiceCertificate->delete();

        return redirect()->back()->with('message', __('commercialInvoiceCertificate.deleted'));
    }

    public function getCertificates(GetCertificatesRequest $request, CommercialInvoice $commercialInvoice)
    {
        return response()->json($commercialInvoice->certificates);
    }

    public function getLc(GetCertificatesRequest $request, CommercialInvoice $commercialInvoice)
    {
        return response()->json($commercialInvoice->letterCredits);
    }

    public function preview(Request $request,CommercialInvoice $commercialInvoice)
    {
        $data = [
            'invoiceTitle' => 'Commercial Invoice',
            'invoice' => $commercialInvoice,
        ];

        $view = view('excel.invoice', $data)->render();

        return response()->json(['view' => $view]);

    }
}
