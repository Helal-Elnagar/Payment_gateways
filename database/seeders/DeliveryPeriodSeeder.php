<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DeliveryPeriodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('delivery_periods')->insert([
            [
                'description' => 'صباحية (من 8 صباحا - 1 ظهرا)',
                'created_at'    => now(),
            ],
            [
                'description' => 'مسائية (من 4 عصرا - 11 مساءا)',
                'created_at'    => now(),
            ],
            
        ]);
    }
}
