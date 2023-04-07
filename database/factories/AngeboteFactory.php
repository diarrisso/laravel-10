<?php

namespace Database\Factories;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AngeboteFactory extends Factory
{
    public function definition(): array
    {
        return [
             'name'  =>  $this->faker->name,
             'price' => $this->faker->numberBetween($min = 1500, $max = 6000),
             'categories_id' =>function () {
                 return factory(App\Categories::class)->create()->id;
                 },

            'image' => $this->faker->image('/angebotes/',640,480, null, false)

        ];
    }
}
