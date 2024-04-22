<?php

namespace App\Exports\Excel;

use App\Models\Invoices\CommercialInvoice;
use App\Models\Invoices\ProformaInvoice;
use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class InvoiceExport implements FromView
{
    private ProformaInvoice|CommercialInvoice $invoice;
    private string $title;

    public function __construct(ProformaInvoice|CommercialInvoice $invoice,string $title = 'Proforma Invoice')
    {
        $this->invoice = $invoice;
        $this->title = $title;
    }

    public function view(): View
    {
        $data = [
            'invoiceTitle' => $this->title,
            'invoice' => $this->invoice,
        ];

        return view('excel.invoice',$data);
    }
}
