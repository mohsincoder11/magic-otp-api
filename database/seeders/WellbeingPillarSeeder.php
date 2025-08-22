<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WellbeingPillar;

class WellbeingPillarSeeder extends Seeder
{
    public function run(): void
    {
        $items = ['Physical', 'Mental', 'Social', 'Financial', 'Emotional'];
        foreach ($items as $name) {
            WellbeingPillar::firstOrCreate(['name' => $name]);
        }
    }
    }

