<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Ramen', 'description' => 'Bowls intensos y reconfortantes', 'status' => true],
            ['name' => 'Corndogs', 'description' => 'Crujientes por fuera, suaves por dentro', 'status' => true],
            ['name' => 'Entradas', 'description' => 'Bocados para abrir el apetito', 'status' => true],
            ['name' => 'Bebidas', 'description' => 'Refrescos y acompañamientos', 'status' => true],
            ['name' => 'Combos', 'description' => 'La mejor relación valor/sabor', 'status' => true],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
