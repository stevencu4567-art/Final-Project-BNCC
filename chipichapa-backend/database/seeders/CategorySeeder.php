<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Makanan & Minuman',
            'Elektronik',
            'Pakaian',
            'Alat Tulis',
            'Perlengkapan Rumah',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['nama_kategori' => $category]);
        }
    }
}