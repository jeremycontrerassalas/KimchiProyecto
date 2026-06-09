<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['category' => 'Ramen', 'name' => 'Ramen Kimchi Original', 'description' => 'Nuestro ramen insignia con caldo intenso y topping coreano.', 'ingredients' => 'Fideos, caldo especiado, huevo, cebollín, carne', 'price' => 28.00, 'featured' => true],
            ['category' => 'Ramen', 'name' => 'Ramen Spicy Cheese', 'description' => 'Ramen cremoso con un toque picante y queso fundido.', 'ingredients' => 'Fideos, caldo spicy, queso, huevo, ají', 'price' => 30.00, 'featured' => true],
            ['category' => 'Corndogs', 'name' => 'Corndog Clásico', 'description' => 'El corndog perfecto para una merienda con estilo.', 'ingredients' => 'Salchicha, masa, panko, queso opcional', 'price' => 14.00, 'featured' => true],
            ['category' => 'Entradas', 'name' => 'Kimchi Fries', 'description' => 'Papas crocantes con salsa y toppings coreanos.', 'ingredients' => 'Papas, salsa kimchi, cebollín, sésamo', 'price' => 16.00, 'featured' => false],
            ['category' => 'Bebidas', 'name' => 'Limonada Coreana', 'description' => 'Bebida fresca con perfil cítrico y dulce.', 'ingredients' => 'Limón, miel, hielo', 'price' => 10.00, 'featured' => false],
            ['category' => 'Combos', 'name' => 'Combo Street Food', 'description' => 'Incluye ramen, corndog y bebida para una experiencia completa.', 'ingredients' => 'Ramen, corndog, bebida', 'price' => 42.00, 'featured' => true],
        ];

        foreach ($items as $item) {
            $category = Category::query()->where('name', $item['category'])->firstOrFail();

            Product::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $category->id,
                    'slug' => Str::slug($item['name']),
                    'description' => $item['description'],
                    'ingredients' => $item['ingredients'],
                    'price' => $item['price'],
                    'image' => 'assets/images/product-placeholder.svg',
                    'featured' => $item['featured'],
                    'status' => true,
                ]
            );
        }
    }
}
