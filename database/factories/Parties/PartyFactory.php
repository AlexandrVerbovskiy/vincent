<?php

namespace Database\Factories\Parties;

use App\Models\City;
use App\Models\Country;
use App\Models\Parties\Party;
use App\Models\Street;
use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
            'post_code' => Str::random(5),
            'city_id' => $city->id,
            'country_id' => $country->id,
            'email' => $this->faker->email,
            'phone' => $this->faker->phoneNumber,
            'fax' => $this->faker->phoneNumber,
            'other_information' => $this->faker->text,
            'sales_term' => $this->faker->word,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Party $party) {
            $times = rand(1, 2);

            $type = Type::whereIn('title', [
                'buyer',
                'consignee',
                'notify party',
                'exporter'
            ])->inRandomOrder()->first();

            $party->types()->attach($type);

            for ($i = 1; $i <= $times; $i++) {
                $numberOfStreets = rand(1, 20);
                $street = Street::find($numberOfStreets);
                $party->streets()->attach($street->id);
            }
        });
    }
}
