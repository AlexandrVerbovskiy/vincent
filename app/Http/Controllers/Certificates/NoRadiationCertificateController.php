<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Requests\Certificates\NoRadiationCertificate\DeleteRequest;
use App\Http\Requests\Certificates\NoRadiationCertificate\StoreRequest;
use App\Http\Requests\Certificates\NoRadiationCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\NoRadiationCertificate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NoRadiationCertificateController extends BaseCertificateController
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
        $noRadiationCertificates = NoRadiationCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($noRadiationCertificates);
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
        return $this->responsePreview($noRadiationCertificate,'preview_no_radiation_certificate');
    }
}
