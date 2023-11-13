<?php

namespace App\Actions\LogisticQuotes\Import;

use App\Models\Currency;
use Lorisleiva\Actions\Concerns\AsAction;

class CheckImportValueAction
{
    use AsAction;

    public function handle(string|null $value, string|null $header, string $defaultCurrency)
    {
        $currencyPattern = '/([A-Z]{3}) (\d+)/'; // USD 100
        $currencyInBracketsPattern = "/\((.*?)\)/"; // Document Fee (AUD)

        if ($value) {
            if (preg_match($currencyPattern, $value, $matches)) {
                $currency = $matches[1]; // Currency
                $value = $matches[2];  // Value

                $currencyRate = Currency::where('code', $currency)->first()->rate;

                return round($value / $currencyRate, 5);
            } else if (preg_match($currencyInBracketsPattern, $header, $matches)) {
                $valueInBrackets = $matches[1];

                $currencyRate = Currency::where('code', $valueInBrackets)->first()->rate;

                return round($value / $currencyRate, 5);
            } else if ($defaultCurrency !== 'USD') {
                $currencyRate = Currency::where('code', $defaultCurrency)->first()->rate;
                return round($value / $currencyRate, 5);
            } else if (preg_match('/^\d+$/', $value)) {
                return intval($value);
            } else {
                return $value;
            }
        } else {
            return null;
        }


    }
}
