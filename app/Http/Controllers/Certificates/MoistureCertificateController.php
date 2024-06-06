<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\MoistureCertificate\DeleteRequest;
use App\Http\Requests\Certificates\MoistureCertificate\StoreRequest;
use App\Http\Requests\Certificates\MoistureCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\MoistureCertificate;
use App\Models\Invoices\CommercialInvoice;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MoistureCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/Moisture/MoistureView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $noRadiationCertificates = MoistureCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($noRadiationCertificates);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created',['item' => 'Certificate of Moisture']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, MoistureCertificate $moistureCertificate)
    {
        $moistureCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificate.updated',['item' => 'Certificate of Moisture']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,MoistureCertificate $moistureCertificate)
    {
        $moistureCertificate->delete();

        return redirect()->back()->with('message', __('certificate.deleted',['item' => 'Certificate of Moisture']));
    }

    public function preview(Request $request,MoistureCertificate $moistureCertificate)
    {
        $data = [
            'htmlTitle' => 'preview_certificate_of_moisture',
            'certificate' => $moistureCertificate,
            'model' => CommercialInvoice::inRandomOrder()->first(),
        ];

        $view = view('pdf.certificates.certificate_of_moisture.template', $data)->render();

        return response()->json(['view' => $view]);
    }

}
