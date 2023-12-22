<?php

namespace App\Http\Controllers\Invoices;

use App\Exports\Excel\CommercialInvoiceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\CommercialInvoice\DeleteRequest;
use App\Http\Requests\Invoices\CommercialInvoice\SortRequest;
use App\Http\Requests\Invoices\CommercialInvoice\StoreCommercialInvoiceRequest;
use App\Http\Requests\Invoices\CommercialInvoice\UpdateCommercialInvoiceRequest;
use App\Models\EstimatedTimeAccomplishment;
use App\Models\Invoices\CommercialInvoice;
use App\Models\PaymentTerm;
use App\Models\SellerBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class CommercialInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Invoices/CommercialInvoice');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $saleOrders = CommercialInvoice::getAllWithFilter($request->validated())
            ->paginate($request->validated('rowsPerPage'), $request->validated('page'));

        return response()->json($saleOrders);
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
    public function store(StoreCommercialInvoiceRequest $request)
    {
        DB::transaction(function () use ($request) {
            $commercialInvoice = CommercialInvoice::create([
//                'logo',
                'title' => $request->validated('title'),
                'invoice_number' => $request->validated('invoice_number'),
                'invoice_issue_date' => $request->validated('invoice_issue_date'),
                'contract_number' => $request->validated('contract_number'),
                'buyer_id' => $request->validated('buyer.id'),
                'exporter_id' => $request->validated('exporter.id'),
                'consignee_id' => $request->validated('consignee.id'),
                'notify_party_id' => $request->validated('notify_party.id'),
                'shipping_company_id' => $request->validated('shipping_company.id'),
                'origin_country_id' => $request->validated('origin_country.id'),
                'destination_country_id' => $request->validated('destination_country.id'),
                // BILL OF LADING // ( none)
                'incoterm_id' => $request->validated('incoterm.id'),
                // PAYMENT TERMS
                'vessel_id' => $request->validated('vessel.id'),
                'port_loading_id' => $request->validated('port_loading.id'),
                'port_discharge_id' => $request->validated('port_discharge.id'),
                'port_destination_id' => $request->validated('port_destination.id'),
                'insured_value' => $request->validated('insured_value'),
                'mark' => $request->validated('mark'),
                'number_of_packing' => $request->validated('number_of_packing'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'description_of_goods' => $request->validated('description_of_goods'),
                'net_cargo_weight' => $request->validated('net_cargo_weight'),
                'unit_price' => $request->validated('unit_price'),
                'total_value' => $request->validated('total_value'),
                'deposit_paid' => $request->validated('deposit_paid'),
                'balance_due' => $request->validated('balance_due'),
                //ETAS
                'bank_id' => SellerBank::firstOrCreate($request->validated('bank'))->id,
                'additional_information' => $request->validated('additional_information'),
                'lc_number' => $request->validated('lc_number'),
            ]);

            if ($request->validated('ETA')) {
                foreach ($request->validated('ETA') as $eta) {
                    $commercialInvoice->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
                }
            }

            if ($request->filled('payment_terms')) {
                foreach ($request->validated('payment_terms') as $paymentTerm) {
                    $commercialInvoice->paymentTerms()->attach(PaymentTerm::firstOrCreate(['name' => $paymentTerm])->id);
                }
            }
        });


        return redirect()->back()->with('message', __('invoices.commercial.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(CommercialInvoice $commercialInvoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CommercialInvoice $commercialInvoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommercialInvoiceRequest $request, CommercialInvoice $commercialInvoice)
    {
        DB::transaction(function () use ($request, $commercialInvoice) {
            $commercialInvoice->update([
//                'logo',
                'title' => $request->validated('title'),
                'invoice_number' => $request->validated('invoice_number'),
                'invoice_issue_date' => $request->validated('invoice_issue_date'),
                'contract_number' => $request->validated('contract_number'),
                'buyer_id' => $request->validated('buyer.id'),
                'exporter_id' => $request->validated('exporter.id'),
                'consignee_id' => $request->validated('consignee.id'),
                'notify_party_id' => $request->validated('notify_party.id'),
                'shipping_company_id' => $request->validated('shipping_company.id'),
                'origin_country_id' => $request->validated('origin_country.id'),
                'destination_country_id' => $request->validated('destination_country.id'),
                // BILL OF LADING // ( none)
                'incoterm_id' => $request->validated('incoterm.id'),
                // PAYMENT TERMS
                'vessel_id' => $request->validated('vessel.id'),
                'port_loading_id' => $request->validated('port_loading.id'),
                'port_discharge_id' => $request->validated('port_discharge.id'),
                'port_destination_id' => $request->validated('port_destination.id'),
                'insured_value' => $request->validated('insured_value'),
                'mark' => $request->validated('mark'),
                'number_of_packing' => $request->validated('number_of_packing'),
                'unit_measure_id' => $request->validated('unit_measure.id'),
                'description_of_goods' => $request->validated('description_of_goods'),
                'net_cargo_weight' => $request->validated('net_cargo_weight'),
                'unit_price' => $request->validated('unit_price'),
                'total_value' => $request->validated('total_value'),
                'deposit_paid' => $request->validated('deposit_paid'),
                'balance_due' => $request->validated('balance_due'),
                //ETAS
                'bank_id' => SellerBank::firstOrCreate($request->validated('bank'))->id,
                'additional_information' => $request->validated('additional_information'),
                'lc_number' => $request->validated('lc_number'),
            ]);

            $commercialInvoice->etas()->detach();
            $commercialInvoice->paymentTerms()->detach();

            if ($request->validated('ETA')) {
                foreach ($request->validated('ETA') as $eta) {
                    $commercialInvoice->etas()->attach(EstimatedTimeAccomplishment::create($eta)->id);
                }
            }

            if ($request->filled('payment_terms')) {
                foreach ($request->validated('payment_terms') as $paymentTerm) {
                    $commercialInvoice->paymentTerms()->attach(PaymentTerm::firstOrCreate(['name' => $paymentTerm])->id);
                }
            }
        });


        return redirect()->back()->with('message', __('invoices.commercial.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteRequest $request, CommercialInvoice $commercialInvoice)
    {
        $commercialInvoice->etas()->detach();
        $commercialInvoice->paymentTerms()->detach();
        $commercialInvoice->delete();

        return redirect()->back()->with('message', __('invoices.commercial.deleted'));
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'commercial_invoice_' . now() . '.xlsx';

        return Excel::download(new CommercialInvoiceExport($request->input()), $fileName);
    }
}
