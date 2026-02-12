<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Plan;


class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run()
    {
        Plan::create([
            'name' => 'Basic',
            'price' => 999,
            'duration_days' => 30
        ]);

        Plan::create([
            'name' => 'Pro',
            'price' => 2499,
            'duration_days' => 90
        ]);

        Plan::create([
            'name' => 'Enterprise',
            'price' => 9999,
            'duration_days' => 365
        ]);
    }
}
