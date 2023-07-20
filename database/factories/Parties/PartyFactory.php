<?php

namespace Database\Factories\Parties;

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
        return [
            'code' => $this->faker->randomNumber(6),
            'name' => $this->faker->name,
            'city_id' => rand(1,700),
            'country_id' => rand(1,228),
            'street_id' => rand(1,20),
            'email' => $this->faker->email,
            'phone' => $this->faker->phoneNumber,
            'fax' => $this->faker->phoneNumber,
            'other_information' => $this->faker->text,
            'sales_term' => $this->faker->word,
            'internal_note' => $this->faker->text,
        ];
    }
}
