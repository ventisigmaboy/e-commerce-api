<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'vicheachheng001@gmail.com'],
            [
                'name' => 'kiddd',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Demo Customer User
        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 3. Categories
        $electronics = Category::firstOrCreate(
            ['slug' => 'electronics'],
            ['name' => 'Electronics', 'description' => 'Gadgets, devices, audio and smart gear']
        );

        $clothing = Category::firstOrCreate(
            ['slug' => 'clothing'],
            ['name' => 'Clothing', 'description' => 'Casual, formal, and activewear for all seasons']
        );

        $footwear = Category::firstOrCreate(
            ['slug' => 'footwear'],
            ['name' => 'Footwear', 'description' => 'Sneakers, running shoes, and formal footwear']
        );

        $accessories = Category::firstOrCreate(
            ['slug' => 'accessories'],
            ['name' => 'Accessories', 'description' => 'Bags, wallets, sunglasses, and personal style gear']
        );

        $home = Category::firstOrCreate(
            ['slug' => 'home-and-living'],
            ['name' => 'Home & Living', 'description' => 'Modern home essentials and lifestyle goods']
        );

        // 4. Products
        $products = [
            [
                'category_id' => $electronics->id,
                'name' => 'Wireless Noise-Cancelling Headphones',
                'slug' => 'wireless-noise-cancelling-headphones',
                'description' => 'Over-ear headphones with active noise cancellation and 40-hour battery life.',
                'price' => 149.99,
                'stock' => 25,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'Smart Fitness Watch',
                'slug' => 'smart-fitness-watch',
                'description' => 'Track your workouts, heart rate, sleep quality, and receive real-time phone notifications.',
                'price' => 79.99,
                'stock' => 40,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $electronics->id,
                'name' => 'Compact Bluetooth Speaker',
                'slug' => 'compact-bluetooth-speaker',
                'description' => 'Waterproof IPX7 portable speaker with crystal clear 360-degree sound.',
                'price' => 34.99,
                'stock' => 60,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Premium Heavyweight Cotton T-Shirt',
                'slug' => 'premium-heavyweight-cotton-t-shirt',
                'description' => '100% combed ringspun cotton relaxed-fit t-shirt with durable ribbed collar.',
                'price' => 24.99,
                'stock' => 120,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Slim Stretch Denim Jeans',
                'slug' => 'slim-stretch-denim-jeans',
                'description' => 'Classic 5-pocket styling with flexible stretch comfort denim in dark wash.',
                'price' => 59.99,
                'stock' => 45,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $clothing->id,
                'name' => 'Cozy Fleece Pullover Hoodie',
                'slug' => 'cozy-fleece-pullover-hoodie',
                'description' => 'Brushed interior fleece with kangaroo pocket and adjustable drawstring hood.',
                'price' => 44.99,
                'stock' => 55,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $footwear->id,
                'name' => 'Aero Cushion Running Shoes',
                'slug' => 'aero-cushion-running-shoes',
                'description' => 'Breathable mesh upper with high-rebound responsive midsole cushioning.',
                'price' => 89.99,
                'stock' => 30,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $footwear->id,
                'name' => 'Classic Leather Loafers',
                'slug' => 'classic-leather-loafers',
                'description' => 'Handcrafted genuine leather dress loafers with durable rubber traction sole.',
                'price' => 119.99,
                'stock' => 18,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Slim RFID Blocking Bifold Wallet',
                'slug' => 'slim-rfid-blocking-bifold-wallet',
                'description' => 'Compact top-grain leather wallet equipped with RFID wireless theft protection.',
                'price' => 29.99,
                'stock' => 85,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Polarized Classic Aviator Sunglasses',
                'slug' => 'polarized-classic-aviator-sunglasses',
                'description' => 'UV400 anti-glare polarized lenses with lightweight titanium metal frame.',
                'price' => 42.50,
                'stock' => 50,
                'image' => null,
                'is_visible' => true,
            ],
            [
                'category_id' => $home->id,
                'name' => 'Insulated Stainless Steel Travel Mug',
                'slug' => 'insulated-stainless-steel-travel-mug',
                'description' => 'Double-wall vacuum insulation keeps drinks hot for 8 hours or cold for 24 hours.',
                'price' => 21.99,
                'stock' => 70,
                'image' => null,
                'is_visible' => true,
            ],
        ];

        foreach ($products as $prodData) {
            Product::firstOrCreate(
                ['slug' => $prodData['slug']],
                $prodData
            );
        }
    }
}
