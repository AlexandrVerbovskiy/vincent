<?php

namespace App\Http\Controllers\Certificates;

use App\Helpers\HtmlToDocxConverter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\NoRadiationCertificate\DeleteRequest;
use App\Http\Requests\Certificates\NoRadiationCertificate\StoreRequest;
use App\Http\Requests\Certificates\NoRadiationCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\NoRadiationCertificate;
use App\Models\Invoices\CommercialInvoice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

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
        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created',['item' => 'No Radiation Certificate']));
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

        return redirect()->back()->with('message', __('certificate.updated',['item' => 'No Radiation Certificate']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, NoRadiationCertificate $noRadiationCertificate)
    {
        $noRadiationCertificate->delete();

        return redirect()->back()->with('message', __('certificate.deleted',['item' => 'No Radiation Certificate']));
    }

    public function preview(Request $request,NoRadiationCertificate $noRadiationCertificate)
    {
        $data = [
            'htmlTitle' => 'preview_no_radiation_certificate',
            'certificate' => $noRadiationCertificate,
            'model' => CommercialInvoice::inRandomOrder()->first(),
        ];

        $view = view('pdf.certificates.no_radiation_certificate.template', $data)->render();

        return response()->json(['view' => $view]);
    }
}
