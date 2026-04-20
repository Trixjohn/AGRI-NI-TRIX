<?php

namespace Database\Seeders;

use App\Models\Crop;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CropSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Crop::insert([
            [
                'name' => 'Rice',
                'price' => '₱50/kg',
                'status' => 'Rising',
                'demand' => 92,
                'yield_estimate' => 820,
            ],
            [
                'name' => 'Corn',
                'price' => '₱30/kg',
                'status' => 'Stable',
                'demand' => 78,
                'yield_estimate' => 640,
            ],
            [
                'name' => 'Banana',
                'price' => '₱45/kg',
                'status' => 'Falling',
                'demand' => 65,
                'yield_estimate' => 520,
            ],
        ]);
    }
}
