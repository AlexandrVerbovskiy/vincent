<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\NonWoodCertificate\DeleteRequest;
use App\Http\Requests\Certificates\NonWoodCertificate\StoreRequest;
use App\Http\Requests\Certificates\NonWoodCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\NonWoodCertificate;
use App\Models\Certificates\NoRadiationCertificate;
use App\Models\Invoices\CommercialInvoice;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NonWoodCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/NonWood/NonWoodView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $nonWoodCertificates = NonWoodCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($nonWoodCertificates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created',['item' => 'Non Wood Certificate']));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, NonWoodCertificate $nonWoodCertificate)
    {
        $nonWoodCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificate.updated',['item' => 'Non Wood Certificate']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,NonWoodCertificate $nonWoodCertificate)
    {
        $nonWoodCertificate->delete();

        return redirect()->back()->with('message', __('certificate.deleted',['item' => 'Non Wood Certificate']));
    }

    public function preview(Request $request,NonWoodCertificate $nonWoodCertificate)
    {
        $data = [
            'htmlTitle' => 'preview_non_wood_certificate',
            'certificate' => $nonWoodCertificate,
            'model' => CommercialInvoice::inRandomOrder()->first(),
        ];

        $view = view('pdf.certificates.non_wood_certificate.template', $data)->render();

        return response()->json(['view' => $view]);
    }

}
