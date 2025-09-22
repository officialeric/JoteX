<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class SampleProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Premium Rice',
                'brand' => 'Kilimo Brand',
                'unit' => 'bag',
                'purchasing_price' => 45000,
                'stock_quantity' => 50,
                'description' => 'High quality rice from local farmers'
            ],
            [
                'name' => 'Cooking Oil',
                'brand' => 'Tanga Oil',
                'unit' => 'liter',
                'purchasing_price' => 3500,
                'stock_quantity' => 100,
                'description' => 'Pure sunflower cooking oil'
            ],
            [
                'name' => 'Sugar',
                'brand' => 'Kilombero Sugar',
                'unit' => 'kg',
                'purchasing_price' => 2800,
                'stock_quantity' => 200,
                'description' => 'Refined white sugar'
            ],
            [
                'name' => 'Maize Flour',
                'brand' => 'Azam Flour',
                'unit' => 'kg',
                'purchasing_price' => 2200,
                'stock_quantity' => 150,
                'description' => 'Fine maize flour for ugali'
            ],
            [
                'name' => 'Tea Leaves',
                'brand' => 'Chai Bora',
                'unit' => 'box',
                'purchasing_price' => 8500,
                'stock_quantity' => 75,
                'description' => 'Premium black tea leaves'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
