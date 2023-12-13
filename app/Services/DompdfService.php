<?php

namespace App\Services;

use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class DompdfService
{
    public static function convertWordToPdf(PhpWord $file, string $fileName): string
    {
        $now = Carbon::now();

        $fileNameHtml = $fileName . $now->format('Y-m-d_H-i-s');

        $writer = IOFactory::createWriter($file, 'HTML');

        if (!Storage::exists('temp/html')) {
            Storage::makeDirectory('temp/html');
        }

//        $writer->save(Storage::path("temp/html/$fileNameHtml.html"));


        $html = Storage::get("temp/html/sale_order_2023-10-17_13-50-43.html");

//        Storage::delete("temp/html/$fileNameHtml.html"); // delete file after read

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultPaperSize', 'A4');

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html, 'UTF-8');

        $dompdf->render();

        Storage::put("temp/pdf/$fileNameHtml.pdf", $dompdf->output());

        return Storage::url("temp/pdf/$fileNameHtml.pdf");
    }
}
