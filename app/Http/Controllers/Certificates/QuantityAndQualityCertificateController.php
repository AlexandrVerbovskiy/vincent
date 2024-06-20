<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Requests\Certificates\QuantityAndQualityCertificate\DeleteRequest;
use App\Http\Requests\Certificates\QuantityAndQualityCertificate\StoreRequest;
use App\Http\Requests\Certificates\QuantityAndQualityCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\QuantityAndQualityCertificate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuantityAndQualityCertificateController extends BaseCertificateController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/QuantityAndQuality/QuantityAndQualityView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $quantityAndQualityCertificates = QuantityAndQualityCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($quantityAndQualityCertificates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created', ['item' => 'Certificate of Quantity and Quality']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, QuantityAndQualityCertificate $quantityAndQualityCertificate)
    {
        $quantityAndQualityCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificate.updated', ['item' => 'Certificate of Quantity and Quality']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, QuantityAndQualityCertificate $quantityAndQualityCertificate)
    {
        $quantityAndQualityCertificate->delete();

        return redirect()->back()->with('message', __('certificate.delete', ['item' => 'Certificate of Quantity and Quality']));
    }

    public function preview(Request $request, QuantityAndQualityCertificate $quantityAndQualityCertificate)
    {
        return $this->responsePreview($quantityAndQualityCertificate,'preview_certificate_of_quantity_and_quality');
    }

}
