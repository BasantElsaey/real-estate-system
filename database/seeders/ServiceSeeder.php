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
                    'image' => 'services/service1.png'
                ],
                [
                    'icon' => 'fa-key',
                    'title' => 'Rent a Home',
                    'description' => 'Discover apartments...',
                    'image' => 'services/service2.png'
                ],
                [
                    'icon' => 'fa-calculator',
                    'title' => 'Property Valuation',
                    'description' => 'Get accurate valuation...',
                    'image' => 'services/service3.png'
                ],

                [
                    'icon' => 'fa-handshake',
                    'title' => 'Sell Your Property',
                    'description' => 'List your property...',
                    'image' => 'services/service4.png'
                ],
                [
                    'icon'=> 'fa-chart-line',
                    'title' => 'Mortgage Advice',
                    'description' => 'Expert mortgage advice...',
                    'image' => 'services/service5.png'
                ],
                [
                    'icon' => 'fa-tools',
                    'title' => 'Property Management',
                    'description' => 'Comprehensive management...',
                    'image' => 'services/service6.png'
                ],
            ];

            \App\Models\Service::insert($services);
        }
    };
