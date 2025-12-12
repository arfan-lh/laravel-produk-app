<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama jika ada
        DB::table('products')->truncate();
        
        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // Create sample products
        $products = [
            [
                'name' => 'Laptop Gaming',
                'description' => 'Laptop gaming dengan spesifikasi tinggi untuk bermain game terbaru',
                'price' => 15000000,
                'stock' => 10,
                'user_id' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Smartphone Flagship',
                'description' => 'Smartphone dengan kamera terbaik dan performa maksimal',
                'price' => 8000000,
                'stock' => 25,
                'user_id' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Headphone Wireless',
                'description' => 'Headphone dengan noise cancellation dan kualitas suara premium',
                'price' => 2500000,
                'stock' => 50,
                'user_id' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}