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
        if(\App\Models\Setting::count() > 0) return;
        
        $setting = [
            'site_name' => 'Real Estate App',
            'site_phone' => '+1 234 567 890',
            'site_email' => 'realestate@gmail.com',
            'hero_title' => 'Find Your Dream Home',
            'hero_subtitle' => 'Best properties in the city',
            'hero_image' => 'hero.jpg',
            'about_title' => 'About Our Real Estate Company',
            'about_description' => 'We are committed to helping you find the perfect property.',
            'about_image1' => 'about1.jpg',
            'about_image2'=> 'about2.jpg',
        ];
        foreach($setting as $key => $value){
                \App\Models\Setting::updateOrCreate(
                    ['key'=> $key],
                    ['value'=> $value],
                );
        };
    }
};
