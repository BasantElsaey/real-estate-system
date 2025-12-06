<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EstateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Estate::truncate();

        $estates = [
            [
                'title' => 'Luxury Villa with Pool',
                'description' => 'Stunning modern villa with private pool and garden.',
                'price' => 2500000,
                'bedrooms' => 6,
                'bathrooms' => 5,
                'area' => 850,
                'type' => 'sale',
                'location' => 'Beverly Hills, Los Angeles',
                'image' => 'estates/estate1.png',
                'featured' => true,
                'active' => true,
            ],
            [
                'title' => 'Modern Downtown Penthouse',
                'description' => 'Panoramic city views from this sleek penthouse.',
                'price' => 1800000,
                'bedrooms' => 3,
                'bathrooms' => 3,
                'area' => 420,
                'type' => 'rent',
                'location' => 'Downtown Dubai',
                'image' => 'estates/estate2.png',
                'featured' => true,
                'active' => true,
            ],
            [
                'title' => 'Beachfront Mansion',
                'description' => 'Exclusive beachfront property with direct sea access.',
                'price' => 8500000,
                'bedrooms' => 8,
                'bathrooms' => 10,
                'area' => 1200,
                'type' => 'sale',
                'location' => 'Malibu, California',
                'image' => 'estates/estate3.png',
                'featured' => true,
                'active' => true,
            ],
        ];

        \App\Models\Estate::insert($estates);
    }
}
