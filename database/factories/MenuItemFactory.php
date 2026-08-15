<?php

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(3, true),
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->randomFloat(2, 3, 60),
            'category' => $this->faker->randomElement([
                'entradas', 'platos_fuertes', 'postres', 'bebidas',
            ]),
            'is_available' => $this->faker->boolean(85),
            'image_url' => $this->faker->imageUrl(640, 480, 'food'),
        ];
    }
}
