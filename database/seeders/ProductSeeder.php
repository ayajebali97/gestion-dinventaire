<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Pro',
                'description' => 'Laptop haute performance',
                'price' => 1299.99,
                'quantity' => 25,
                'minimum_stock_level' => 10,
                'category_id' => 1,
                'supplier_id' => 1,
            ],
            [
                'name' => 'Souris sans fil',
                'description' => 'Souris ergonomique',
                'price' => 29.99,
                'quantity' => 150,
                'minimum_stock_level' => 50,
                'category_id' => 1,
                'supplier_id' => 1,
            ],
            [
                'name' => 'Clavier mécanique',
                'description' => 'Clavier gaming RGB',
                'price' => 149.99,
                'quantity' => 5,
                'minimum_stock_level' => 20,
                'category_id' => 1,
                'supplier_id' => 2,
            ],
            [
                'name' => 'T-Shirt',
                'description' => 'T-Shirt coton 100%',
                'price' => 24.99,
                'quantity' => 200,
                'minimum_stock_level' => 30,
                'category_id' => 2,
                'supplier_id' => 2,
            ],
            [
                'name' => 'Jeans',
                'description' => 'Jeans confortable',
                'price' => 59.99,
                'quantity' => 80,
                'minimum_stock_level' => 25,
                'category_id' => 2,
                'supplier_id' => 3,
            ],
            [
                'name' => 'Laravel Guide',
                'description' => 'Guide complet Laravel 10',
                'price' => 39.99,
                'quantity' => 50,
                'minimum_stock_level' => 15,
                'category_id' => 3,
                'supplier_id' => 3,
            ],
            [
                'name' => 'PHP Basics',
                'description' => 'Introduction à PHP',
                'price' => 29.99,
                'quantity' => 8,
                'minimum_stock_level' => 20,
                'category_id' => 3,
                'supplier_id' => 4,
            ],
            [
                'name' => 'Café Premium',
                'description' => 'Café moulu arabica',
                'price' => 12.99,
                'quantity' => 300,
                'minimum_stock_level' => 100,
                'category_id' => 4,
                'supplier_id' => 4,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
