<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Requests\Certificates\BeneficiaryCertificate\DeleteRequest;
use App\Http\Requests\Certificates\BeneficiaryCertificate\StoreRequest;
use App\Http\Requests\Certificates\BeneficiaryCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\BeneficiaryCertificate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BeneficiaryCertificateController extends BaseCertificateController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/Beneficiary/BeneficiaryView');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $beneficiaryCertificate = BeneficiaryCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($beneficiaryCertificate);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {

        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created',['item' => 'Beneficiary Certificate']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, BeneficiaryCertificate $beneficiaryCertificate)
    {
        $beneficiaryCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificate.updated',['item' => 'Beneficiary Certificate']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,BeneficiaryCertificate $beneficiaryCertificate)
    {
        $beneficiaryCertificate->delete();

        return redirect()->back()->with('message', __('certificate.deleted',['item' => 'Beneficiary Certificate']));
    }

    public function preview(Request $request,BeneficiaryCertificate $beneficiaryCertificate)
    {
        return $this->responsePreview($beneficiaryCertificate,'preview_certificate_for_beneficiary');
    }
}
