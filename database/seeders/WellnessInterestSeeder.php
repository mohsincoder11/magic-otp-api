<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WellnessInterest;

class WellnessInterestSeeder extends Seeder
{
    public function run(): void
    {
        $items = ['Yoga', 'Meditation', 'Fitness', 'Nutrition', 'Sleep', 'Breathwork'];
        foreach ($items as $name) {
            WellnessInterest::firstOrCreate(['name' => $name]);
        }
    }
}
