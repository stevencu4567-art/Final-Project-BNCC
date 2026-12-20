<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'nama_barang' => substr($this->faker->words(3, true), 0, 80),
            'harga_barang' => $this->faker->numberBetween(5000, 500000),
            'jumlah_barang' => $this->faker->numberBetween(0, 50),
            'foto_barang' => null,
        ];
    }
}