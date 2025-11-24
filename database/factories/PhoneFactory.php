<?php

namespace Database\Factories;

use App\Models\Phone;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class PhoneFactory extends Factory
{
    protected $model = Phone::class;

    public function definition(): array
    {
        return [
            'phone_brand' => fake()->company(),
            'phone_model' => fake()->word(),
            'phone_price' => fake()->randomFloat(2, 100, 2000),
            'phone_display_size' => fake()->numberBetween(4, 7),
            'phone_is_smartphone' => fake()->boolean(),
            'barcode' => fake()->bothify('??#####??'),
            // Selecciona aleatoriamente un ID de categoría existente, si no hay ninguna, asigna 1 por defecto
            'fk_category_phone' => Category::inRandomOrder()->first()->id ?? 1, 
        ];
    }
}
