<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Électronique', 'description' => 'Produits électroniques et informatiques'],
            ['name' => 'Vêtements', 'description' => 'Vêtements et accessoires'],
            ['name' => 'Livres', 'description' => 'Livres et publications'],
            ['name' => 'Aliments', 'description' => 'Produits alimentaires'],
            ['name' => 'Matériel de bureau', 'description' => 'Fournitures de bureau'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
