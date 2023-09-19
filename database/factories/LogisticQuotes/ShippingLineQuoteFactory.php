<?php

namespace Database\Factories\LogisticQuotes;

use App\Models\RateInformation;
use Database\Factories\RateInformationFactory;
use Database\Factories\ShippingCompanyFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LogisticQuotes\ShippingLineQuote>
 */
class ShippingLineQuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shipping_company_id' => function (){
                return ShippingCompanyFactory::new()->create()->id;
            },
            'rate_information_id' => function () {
                return RateInformationFactory::new()->create()->id;
            },
        ];
    }
}
