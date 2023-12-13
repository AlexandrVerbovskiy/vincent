<?php

namespace App\Actions\LogisticQuotes\Import;

use Lorisleiva\Actions\Concerns\AsAction;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PrepareSheetToImportAction
{
    use AsAction;

    public function handle(string $file,int $offset)
    {
        $spreadsheet = IOFactory::load($file);

        $sheet = $spreadsheet->getSheet(0);

        $data = $sheet->toArray();

        $headers = $data[$offset - 1];

        $transportQuotes = array_slice($data,$offset);

        $result = [];

        foreach ($transportQuotes as $transportQuote){
            if (!empty(array_filter($transportQuote))){
                $result[] = array_combine($headers, $transportQuote);
            }else{
                break;
            }
        }

        foreach ($result as $itemKey => $item){
            foreach ($item as $key => $value){
                $item[trim(str_replace(["\r", "\n", "'", "\""], '', $key))] = $value;
            }
            $result[$itemKey] = $item;
        }

        return $result;
    }
}
