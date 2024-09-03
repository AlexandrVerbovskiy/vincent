<?php

namespace App\Http\Controllers\Certificates;

use App\Http\Controllers\Controller;
use App\Models\Certificates\LetterCredit;
use App\Models\Invoices\CommercialInvoice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BaseCertificateController extends Controller
{
    protected function responsePreview(Model $certificate,string $certificateName)
    {
        $data = [
            'htmlTitle' => $certificateName,
            'certificate' => $certificate,
            'model' => CommercialInvoice::inRandomOrder()->first(),
            'letterCredit' => LetterCredit::getRandomScrappedLC(),
        ];

        $view = view('pdf.certificates.template', $data)->render();

        return response()->json(['view' => $view]);
    }
}
