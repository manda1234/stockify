<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Laptop Lenovo ThinkPad',
                'sku' => 'LAPTOP001',
                'description' => 'Laptop bisnis dengan prosesor Intel Core i7',
                'purchase_price' => 8000000,
                'selling_price' => 9500000,
                'minimum_stock' => 5,
                'current_stock' => 10,
            ],
            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Monitor LG 24 Inch',
                'sku' => 'MONITOR001',
                'description' => 'Monitor Full HD dengan panel IPS',
                'purchase_price' => 1500000,
                'selling_price' => 1999000,
                'minimum_stock' => 10,
                'current_stock' => 3,
            ],
            [
                'category_id' => 2,
                'supplier_id' => 2,
                'name' => 'Kaos Polos Putih',
                'sku' => 'KAOS001',
                'description' => 'Kaos 100% katun berkualitas tinggi',
                'purchase_price' => 25000,
                'selling_price' => 49000,
                'minimum_stock' => 50,
                'current_stock' => 20,
            ],
            [
                'category_id' => 3,
                'supplier_id' => 3,
                'name' => 'Minyak Goreng 2L',
                'sku' => 'MINYAK001',
                'description' => 'Minyak goreng murni berkualitas premium',
                'purchase_price' => 22000,
                'selling_price' => 35000,
                'minimum_stock' => 100,
                'current_stock' => 45,
            ],
            [
                'category_id' => 4,
                'supplier_id' => 1,
                'name' => 'Kursi Kantor Ergonomis',
                'sku' => 'KURSI001',
                'description' => 'Kursi kantor dengan dukungan lumbar',
                'purchase_price' => 1200000,
                'selling_price' => 1799000,
                'minimum_stock' => 8,
                'current_stock' => 12,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}