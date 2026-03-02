<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Produk elektronik dan perangkat digital',
            ],
            [
                'name' => 'Pakaian',
                'description' => 'Produk pakaian dan fashion',
            ],
            [
                'name' => 'Makanan',
                'description' => 'Produk makanan dan minuman',
            ],
            [
                'name' => 'Perlengkapan Rumah',
                'description' => 'Perlengkapan dan furnitur rumah tangga',
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Produk kesehatan dan kecantikan',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}