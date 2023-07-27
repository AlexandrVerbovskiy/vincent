<?php

namespace Database\Factories\Parties;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Parties\Party>
 */
class PartyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $country = Country::has('cities')->inRandomOrder()->first();

        $city = City::where('country_id', $country->id)->inRandomOrder()->first();

        return [
            'code' => $this->faker->randomNumber(6),
            'name' => $this->faker->name,
            'city_id' => $city->id,
            'country_id' => $country->id,
            'email' => $this->faker->email,
            'phone' => $this->faker->phoneNumber,
            'fax' => $this->faker->phoneNumber,
            'other_information' => $this->faker->text,
            'sales_term' => $this->faker->word,
            'internal_note' => $this->faker->text,
        ];
    }
}
