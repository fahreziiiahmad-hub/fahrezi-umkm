<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Umkm;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Categories
        $categories = [
            'Makanan & Minuman',
            'Fashion',
            'Kerajinan Tangan',
            'Kecantikan',
            'Pertanian',
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat),
            ]);
        }

        // Create UMKM Owner
        $owner = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'owner@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);

        // Create UMKM
        $umkm = Umkm::create([
            'user_id' => $owner->id,
            'name' => 'Keripik Pisang Budi',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
            'contact' => '081234567890',
            'description' => 'Produsen keripik pisang aneka rasa yang renyah dan gurih.',
            'status' => 'approved',
        ]);

        // Create Products
        $products = [
            [
                'name' => 'Keripik Pisang Coklat',
                'description' => 'Keripik pisang dengan balutan coklat premium.',
                'price' => 15000,
                'stock' => 100,
                'image' => 'products/keripik_pisang_coklat.png',
            ],
            [
                'name' => 'Keripik Pisang Keju',
                'description' => 'Keripik pisang dengan taburan keju asli.',
                'price' => 16000,
                'stock' => 80,
                'image' => 'products/keripik_pisang_keju.png',
            ],
        ];

        foreach ($products as $prodData) {
            $imagePath = $prodData['image'];
            unset($prodData['image']);
            
            $product = Product::create(array_merge($prodData, ['umkm_id' => $umkm->id]));
            $product->categories()->attach(Category::where('slug', 'makanan-minuman')->first());
            
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
            ]);
        }
    }
}
