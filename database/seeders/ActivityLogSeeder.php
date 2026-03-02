<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;

class ActivityLogSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 20; $i++) {
            ActivityLog::create([
                'user_id' => 1,
                'action' => ['Login','Create','Update','Delete'][rand(0,3)],
                'reference_type' => 'Product',
                'reference_id' => rand(100,200),
                'created_at' => now()->subDays(rand(0,30))
            ]);
        }
    }
}
