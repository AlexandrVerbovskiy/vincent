<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\SanitationCertificate\StoreRequest;
use App\Http\Requests\Certificates\SanitationCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\SanitationCertificate;
use App\Models\Invoices\CommercialInvoice;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SanitationCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/Sanitation/SanitationView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $sanitationCertificates = SanitationCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($sanitationCertificates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created',['item' => 'Sanitation Certificate']));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, SanitationCertificate $sanitationCertificate)
    {
        $sanitationCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificate.updated',['item' => 'Sanitation Certificate']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(SanitationCertificate $sanitationCertificate)
    {
        $sanitationCertificate->delete();

        return redirect()->back()->with('message', __('certificate.deleted',['item' => 'Sanitation Certificate']));
    }

    public function preview(Request $request,SanitationCertificate $sanitationCertificate)
    {
        $data = [
            'htmlTitle' => 'preview_no_radiation_certificate',
            'certificate' => $sanitationCertificate,
            'model' => CommercialInvoice::inRandomOrder()->first(),
        ];

        $view = view('pdf.certificates.sanitation_certificate.template', $data)->render();

        return response()->json(['view' => $view]);
    }

}
