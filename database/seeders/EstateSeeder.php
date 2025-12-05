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
        if(\App\Models\Estate::count() > 0) return; // Prevent duplicate seeding

            $estates = [
                [
                    'title' => 'Modern Family Home',
                    'description' => 'A beautiful modern family home located in the suburbs.',
                    'price' => 350000,
                    'bedrooms' => 4,
                    'bathrooms' => 3,
                    'area' => 2500.50,
                    'type' => 'sale',
                    'featured' => true,
                    'location' => '123 Main St, Springfield',
                    'image' => 'estate1.jpg',
                ],
                [
                    'title' => 'Downtown Apartment',
                    'description' => 'A stylish apartment in the heart of the city.',
                    'price' => 450000,
                    'bedrooms' => 2,
                    'bathrooms' => 2,
                    'area' => 1200.75,
                    'type' => 'sale',
                    'featured' => false,
                    'location' => '456 Elm St, Metropolis',
                    'image' => 'estate2.jpg',
                ],
                [
                    'title' => 'Cozy Cottage',
                    'description' => 'A charming cottage perfect for a weekend getaway.',
                    'price' => 250000,
                    'bedrooms' => 3,
                    'bathrooms' => 2,
                    'area' => 1800.00,
                    'type' => 'rent',
                    'featured' => true,
                    'location' => '789 Oak St, Greenville',
                    'image' => 'estate3.jpg',
                ],
            ];

            foreach ($estates as $estate) {
                \App\Models\Estate::insert($estate);
            }
        }
    };
