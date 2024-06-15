<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificates\ShippingLineCertificate\DeleteRequest;
use App\Http\Requests\Certificates\ShippingLineCertificate\StoreRequest;
use App\Http\Requests\Certificates\ShippingLineCertificate\UpdateRequest;
use App\Http\Requests\SortRequest;
use App\Models\Certificates\BaseCertificate;
use App\Models\Certificates\LetterCredit;
use App\Models\Certificates\ShippingLineCertificate;
use App\Models\Invoices\CommercialInvoice;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShippingLineCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Certificates/ShippingLine/ShippingLineView');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $shippingLineCertificates = ShippingLineCertificate::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($shippingLineCertificates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        BaseCertificate::createFromRequest($request);

        return redirect()->back()->with('message', __('certificate.created',['item' => 'Shipping Line Certificate']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ShippingLineCertificate $shippingLineCertificate)
    {
        $shippingLineCertificate->update($request->validated());

        return redirect()->back()->with('message', __('certificate.updated',['item' => 'Shipping Line Certificate']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request,ShippingLineCertificate $shippingLineCertificate)
    {
        $shippingLineCertificate->delete();

        return redirect()->back()->with('message', __('certificate.deleted',['item' => 'Shipping Line Certificate']));
    }

    public function preview(Request $request,ShippingLineCertificate $shippingLineCertificate)
    {
        $data = [
            'htmlTitle' => 'preview_shipping_line_certificate',
            'certificate' => $shippingLineCertificate,
            'model' => CommercialInvoice::inRandomOrder()->first(),
            'letterCredit' => LetterCredit::getRandomScrappedLC(),
        ];

        $view = view('pdf.certificates.template', $data)->render();

        return response()->json(['view' => $view]);
    }

}
