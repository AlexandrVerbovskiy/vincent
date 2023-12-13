<?php

namespace App\Http\Controllers;

use App\Http\Requests\Import\HeaderExcelRequest;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportController extends Controller
{
    public function getHeadersExcel(HeaderExcelRequest $request)
    {
        $tempFilePath = $request->file('file')[0]->getRealPath();

        $spreadsheet = IOFactory::load($tempFilePath);

        $sheet = $spreadsheet->getSheet(0);

        $data = $sheet->toArray();

        $headers = $data[$request->validated('header_offset') - 1];

        $headers = array_filter($headers, function($value) {
            return $value !== null;
        });

        $result = str_replace(array("\r", "\n", "'", "\""), '', $headers);

        return redirect()->back()->with('data', $result);
    }
}
