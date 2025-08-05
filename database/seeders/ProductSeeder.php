<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Dog Shampoo',
            'price' => 150,
        ]);

        Product::create([
            'name' => 'Pet Vitamins',
            'price' => 300,
        ]);

        Product::create([
            'name' => 'Flea Collar',
            'price' => 200,
        ]);

        Product::create([
            'name' => 'Grooming Kit',
            'price' => 450,
        ]);

        Product::create([
            'name' => 'Dog Food 5kg',
            'price' => 650,
        ]);
    }
}
