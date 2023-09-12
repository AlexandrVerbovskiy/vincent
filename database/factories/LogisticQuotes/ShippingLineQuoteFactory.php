<?php

namespace Database\Factories\LogisticQuotes;

use App\Models\RateInformation;
use Database\Factories\RateInformationFactory;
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
            'shipping_line_code' => $this->faker->word,
            'shipping_line_name' => $this->faker->company,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'description' => $this->faker->text,
            'rate_information_id' => function () {
                return RateInformationFactory::new()->create()->id;
            },
        ];
    }
}
