<?php

namespace Database\Factories;

use App\Models\Blogpost;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogpostFactory extends Factory
{
    protected $model = Blogpost::class;

    public function definition()
    {
        return [
            'titel' => $this->faker->sentence(),
            'sub_tekst' => $this->faker->text(200),
            'tekst' => $this->faker->text(),
            'afbeelding' => 'regen' . rand(1, 10) . '.jpg',
            'datum' => fake()->randomElement(['12 maart 2024', '28 april 2024', '30 december 2024', '15 oktober 2024', '07 januari 2024', '02 augustus 2024', '23 juni 2024']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
