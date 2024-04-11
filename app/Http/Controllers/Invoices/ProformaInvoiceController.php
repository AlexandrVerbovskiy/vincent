<?php

namespace App\Http\Controllers\Invoices;

use App\Exports\Excel\ProformaInvoiceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\ProformaInvoice\SortRequest;
use App\Models\Invoices\ProformaInvoice;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ProformaInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Tabs/Invoices/ProformaInvoice');
    }

    /**
     * Display the all resources.
     */
    public function get(SortRequest $request)
    {
        $saleOrders = ProformaInvoice::getAllWithFilter($request->validated())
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProformaInvoice $proformaInvoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProformaInvoice $proformaInvoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProformaInvoice $proformaInvoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProformaInvoice $proformaInvoice)
    {
        //
    }

    public function exportToExcel(Request $request)
    {
        $fileName = 'proforma_invoices_' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new ProformaInvoiceExport($request->input()), $fileName);
    }

}
