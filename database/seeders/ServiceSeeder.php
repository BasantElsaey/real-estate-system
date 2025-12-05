<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if(\App\Models\Service::count() > 0) return;

            $services = [
                [
                    'icon' => 'fa-home',
                    'title' => 'Buy a Home',
                    'description' => 'Find your perfect property...',
                    'image' => 'services/buy.jpg'
                ],
                [
                    'icon' => 'fa-key',
                    'title' => 'Rent a Home',
                    'description' => 'Discover apartments...',
                    'image' => 'services/rent.jpg'
                ],
                [
                    'icon' => 'fa-calculator',
                    'title' => 'Property Valuation',
                    'description' => 'Get accurate valuation...',
                    'image' => 'services/valuation.jpg'
                ],

                [
                    'icon' => 'fa-handshake',
                    'title' => 'Sell Your Property',
                    'description' => 'List your property...',
                    'image' => 'services/sell.jpg'
                ],
            ];

            foreach ($services as $service) {
                \App\Models\Service::insert($service);
            }
        }
    };
