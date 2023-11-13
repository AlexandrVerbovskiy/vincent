<?php

namespace App\Actions\LogisticQuotes\ShippingLineQuotes;

use App\Models\Currency;
use Lorisleiva\Actions\Concerns\AsAction;

class CalculateOverallFreightRateAction
{
    use AsAction;

    public function handle(array $data)
    {
        $data['overall_freight_rate'] = array_sum([
            $data['sea'],
            $data['bunker'],
            $data['document_fee'],
            $data['equipment_maintenance_fee'],
        ]);

        return $data;
    }
}
