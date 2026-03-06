<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('activity_logs')->truncate();

        $users = [1, 2]; // ID user contoh
        $actions = [
            'Create Kategori: Kesehatan',
            'Update Produk: chitato',
            'Delete Supplier: PT Mitra Dagang Sejahtera',
            'Update Kategori: Elektronik',
            'Create Produk: Indomie Goreng',
            'Delete Produk: Teh Botol'
        ];
        $referenceTypes = ['Category', 'Product', 'Supplier'];

        // Buat 15 record dengan tanggal random 30 hari terakhir
        for ($i = 0; $i < 15; $i++) {
            $randomDate = now()->subDays(rand(0, 29));
            ActivityLog::create([
                'user_id' => $users[array_rand($users)],
                'action' => $actions[array_rand($actions)],
                'reference_type' => $referenceTypes[array_rand($referenceTypes)],
                'reference_id' => rand(1, 25),
                'created_at' => $randomDate,
                'updated_at' => $randomDate
            ]);
        }
    }
}