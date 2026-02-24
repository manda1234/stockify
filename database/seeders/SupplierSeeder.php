<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Elektronik Indonesia',
                'address' => 'Jalan Merdeka No. 123, Jakarta',
                'phone' => '021-1234567',
                'email' => 'info@elektronik.id',
            ],
            [
                'name' => 'CV Fashion Nusantara',
                'address' => 'Jalan Sultan Iskandar No. 45, Bandung',
                'phone' => '022-9876543',
                'email' => 'contact@fashion.co.id',
            ],
            [
                'name' => 'UD Makanan Segar',
                'address' => 'Jalan Ahmad Yani No. 67, Surabaya',
                'phone' => '031-5555555',
                'email' => 'makanan@fresh.id',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}