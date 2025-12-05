<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if(\App\Models\Blog::count() > 0) return;

            $blogs = [
                [
                    'title' => 'Tips for First-Time Home Buyers',
                    'active' => true,
                    'content' => 'Buying your first home can be both exciting and overwhelming. Here are some essential tips to help you navigate the process...',
                    'image' => 'blogs/first_time_buyers.jpg',
                ],
                [
                    'title' => 'How to Stage Your Home for Sale',
                    'active' => false,
                    'content' => 'Staging your home can significantly impact its sale potential. Here are some effective techniques to make your home more appealing...',
                    'image' => 'blogs/home_staging.jpg',
                ],
                [
                    'title' => 'Understanding Real Estate Market Trends',
                    'active' => true,
                    'content' => 'The real estate market is constantly evolving. Staying informed about the latest trends can help you make better investment decisions...',
                    'image' => 'blogs/market_trends.jpg',
                ],
            ];

            foreach ($blogs as $blog) {
                \App\Models\Blog::insert($blog);
            }
        }
    }
