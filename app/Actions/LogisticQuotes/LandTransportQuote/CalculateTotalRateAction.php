<?php

namespace App\Actions\LogisticQuotes\LandTransportQuote;

use App\Models\Setting;
use Lorisleiva\Actions\Concerns\AsAction;

class CalculateTotalRateAction
{
    use AsAction;

    public function handle(array $data)
    {
        $totalRateCoefficient = Setting::where('key', 'TOTAL_RATE_COEFFICIENT')->first();

        $data['total_rate_before_au_gst'] = array_sum([
            $data['transport_rate'],
            $data['wharf_fee'],
            $data['fuel_surcharge'],
            $data['energy_surcharge'],
            $data['booking_fee'],
            $data['container_chain_fee'],
            $data['other_fee']
        ]);

        $data['total_rate_after_au_gst'] = $data['total_rate_before_au_gst'] * $totalRateCoefficient->value;

        return $data;
    }
}
