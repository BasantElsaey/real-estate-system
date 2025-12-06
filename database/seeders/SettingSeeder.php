<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name',        'value' => 'Dream Estate'],
            ['key' => 'hero_title',       'value' => 'Find Your Dream Home'],
            ['key' => 'hero_subtitle',    'value' => 'Luxury Properties in Prime Locations'],
            ['key' => 'email',            'value' => 'info@dreamestate.com'],
            ['key' => 'phone',            'value' => '+1 (555) 123-4567'],
            ['key' => 'address',          'value' => '123 Luxury St, Beverly Hills, CA'],
            ['key' => 'about_title',      'value' => 'About Us'],
            ['key' => 'about_content',    'value' => 'We are the leading luxury real estate company in the region, offering exclusive properties with exceptional service.'],
            ['key' => 'hero_image',       'value' => 'hero.jpg'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

    }
}
