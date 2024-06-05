<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\OriginCertificate\DeleteRequest;
use App\Http\Requests\Certificates\OriginCertificate\StoreRequest;
use App\Http\Requests\Certificates\OriginCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\OriginCertificate;
use App\Models\Invoices\CommercialInvoice;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OriginCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/Origin/OriginView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $originCertificates = OriginCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($originCertificates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created',['item' => 'Certificate of Origin']));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, OriginCertificate $originCertificate)
    {
        $originCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificate.updated',['item' => 'Certificate of Origin']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,OriginCertificate $originCertificate)
    {
        $originCertificate->delete();

        return redirect()->back()->with('message', __('certificate.deleted',['item' => 'Certificate of Origin']));
    }

    public function preview(Request $request,OriginCertificate $originCertificate)
    {
        $data = [
            'htmlTitle' => 'preview_certificate_of_origin',
            'certificate' => $originCertificate,
            'model' => CommercialInvoice::inRandomOrder()->first(),
        ];

        $view = view('pdf.certificates.certificate_of_origin.template', $data)->render();

        return response()->json(['view' => $view]);
    }
}
