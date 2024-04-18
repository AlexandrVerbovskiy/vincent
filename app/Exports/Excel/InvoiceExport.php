<?php

namespace App\Exports\Excel;

use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class InvoiceExport implements FromView
{
    public function view(): View
    {
        return view('excel.invoice');
    }
}
