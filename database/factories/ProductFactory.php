<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'name' => $this->faker->sentence(5),
            'price' => $this->faker->numberBetween(5, 500),
            'description' => $this->faker->text(100),
        ];
    }
}
