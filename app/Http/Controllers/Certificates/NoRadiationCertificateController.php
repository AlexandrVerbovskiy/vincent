<?php

namespace App\Http\Controllers\Certificates;

use App\Helpers\HtmlToDocxConverter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\NoRadiationCertificate\DeleteRequest;
use App\Http\Requests\Certificates\NoRadiationCertificate\StoreRequest;
use App\Http\Requests\Certificates\NoRadiationCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\NoRadiation\NoRadiationCertificate;
use App\Models\Invoices\CommercialInvoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class NoRadiationCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/NoRadiation/NoRadiationView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $NoRadiationCertificates = NoRadiationCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($NoRadiationCertificates);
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
        NoRadiationCertificate::create($request->validated());

        return redirect()->back()->with('message', __('certificates/noRadiation.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(NoRadiationCertificate $noRadiationCertificate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NoRadiationCertificate $noRadiationCertificate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, NoRadiationCertificate $noRadiationCertificate)
    {
        $noRadiationCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificates/noRadiation.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, NoRadiationCertificate $noRadiationCertificate)
    {
        $noRadiationCertificate->delete();

        return redirect()->back()->with('message', __('certificates/noRadiation.deleted'));
    }

    public function exportToPdf(Request $request, NoRadiationCertificate $noRadiationCertificate)
    {
        $now = Carbon::now();

        $fileNameHtml = "no_radiation_certificate_$noRadiationCertificate->id" . '_' . $now->format('Y-m-d_H-i-s');
        $filePath = "temp/pdf/certificates/$fileNameHtml.pdf";

        $data = [
            'htmlTitle' => $fileNameHtml,
            'certificate' => $noRadiationCertificate,
        ];

        $pdf = PDF::loadView('pdf.certificates.no_radiation.template', $data);

        $link = Storage::url($filePath);

        Storage::put($filePath, $pdf->output());

        return response()->json(['link' => $link]);
    }

    public function exportToDocx(Request $request, NoRadiationCertificate $noRadiationCertificate)
    {
        $now = Carbon::now();

        $fileNameHtml = "no_radiation_certificate_$noRadiationCertificate->id" . '_' . $now->format('Y-m-d_H-i-s');

        $data = [
            'htmlTitle' => $fileNameHtml,
            'certificate' => $noRadiationCertificate,
        ];

        $docx = new HtmlToDocxConverter($data);
        $docx->addHeader('pdf.certificates.no_radiation.parts.header');
        $docx->addBlock('pdf.certificates.no_radiation.parts.dates',1,1);
        $docx->addBlock('pdf.certificates.no_radiation.parts.title',1);
        $docx->addBlock('pdf.certificates.no_radiation.parts.body',1);
        $docx->addFooter('pdf.certificates.no_radiation.parts.footer');
        $docx->saveFile($fileNameHtml);

        return response()->download("$fileNameHtml.docx")->deleteFileAfterSend(true);
    }
}
