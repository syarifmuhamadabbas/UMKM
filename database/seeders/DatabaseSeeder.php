<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['nama' => 'Makanan', 'slug' => 'makanan', 'deskripsi' => 'Produk makanan lokal'],
            ['nama' => 'Minuman', 'slug' => 'minuman', 'deskripsi' => 'Produk minuman lokal'],
            ['nama' => 'Kerajinan Tangan', 'slug' => 'kerajinan-tangan', 'deskripsi' => 'Produk kerajinan tangan'],
            ['nama' => 'Pakaian', 'slug' => 'pakaian', 'deskripsi' => 'Produk pakaian dan fashion'],
            ['nama' => 'Aksesoris', 'slug' => 'aksesoris', 'deskripsi' => 'Produk aksesoris'],
            ['nama' => 'Pertanian', 'slug' => 'pertanian', 'deskripsi' => 'Produk hasil pertanian'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create UMKM Owners and their UMKMs
        $umkmData = [
            [
                'user' => ['name' => 'Budi Santoso', 'email' => 'budi@example.com'],
                'umkm' => [
                    'nama_usaha' => 'Keripik Bu Budi',
                    'alamat' => 'Jl. Merdeka No. 123, Jakarta Selatan',
                    'kontak' => '081234567890',
                    'deskripsi' => 'UMKM yang memproduksi berbagai jenis keripik dengan bumbu khas Nusantara.',
                ],
                'products' => [
                    ['nama' => 'Keripik Singkong Pedas', 'harga' => 15000, 'stok' => 100, 'categories' => [1]],
                    ['nama' => 'Keripik Pisang Manis', 'harga' => 12000, 'stok' => 80, 'categories' => [1]],
                    ['nama' => 'Keripik Tempe Original', 'harga' => 18000, 'stok' => 50, 'categories' => [1]],
                ],
            ],
            [
                'user' => ['name' => 'Siti Rahayu', 'email' => 'siti@example.com'],
                'umkm' => [
                    'nama_usaha' => 'Batik Cantik Siti',
                    'alamat' => 'Jl. Pahlawan No. 45, Yogyakarta',
                    'kontak' => '082345678901',
                    'deskripsi' => 'Pengrajin batik tulis dengan motif tradisional dan modern.',
                ],
                'products' => [
                    ['nama' => 'Batik Tulis Motif Parang', 'harga' => 350000, 'stok' => 20, 'categories' => [4]],
                    ['nama' => 'Batik Cap Motif Mega Mendung', 'harga' => 175000, 'stok' => 35, 'categories' => [4]],
                    ['nama' => 'Syal Batik Premium', 'harga' => 85000, 'stok' => 40, 'categories' => [4, 5]],
                ],
            ],
            [
                'user' => ['name' => 'Ahmad Wijaya', 'email' => 'ahmad@example.com'],
                'umkm' => [
                    'nama_usaha' => 'Kopi Nusantara Ahmad',
                    'alamat' => 'Jl. Raya Bogor No. 78, Bogor',
                    'kontak' => '083456789012',
                    'deskripsi' => 'Produksi kopi specialty dari berbagai daerah di Indonesia.',
                ],
                'products' => [
                    ['nama' => 'Kopi Gayo Arabica 250gr', 'harga' => 75000, 'stok' => 60, 'categories' => [2, 6]],
                    ['nama' => 'Kopi Toraja Robusta 250gr', 'harga' => 65000, 'stok' => 45, 'categories' => [2, 6]],
                    ['nama' => 'Kopi Blend Nusantara 500gr', 'harga' => 120000, 'stok' => 30, 'categories' => [2, 6]],
                ],
            ],
            [
                'user' => ['name' => 'Dewi Lestari', 'email' => 'dewi@example.com'],
                'umkm' => [
                    'nama_usaha' => 'Anyaman Dewi',
                    'alamat' => 'Jl. Veteran No. 56, Bandung',
                    'kontak' => '084567890123',
                    'deskripsi' => 'Kerajinan anyaman rotan dan bambu berkualitas tinggi.',
                ],
                'products' => [
                    ['nama' => 'Tas Rotan Bulat', 'harga' => 185000, 'stok' => 25, 'categories' => [3, 5]],
                    ['nama' => 'Keranjang Bambu Set 3pcs', 'harga' => 95000, 'stok' => 40, 'categories' => [3]],
                    ['nama' => 'Tudung Saji Anyaman', 'harga' => 55000, 'stok' => 60, 'categories' => [3]],
                ],
            ],
        ];

        foreach ($umkmData as $data) {
            // Create User
            $user = User::create([
                'name' => $data['user']['name'],
                'email' => $data['user']['email'],
                'password' => Hash::make('password'),
                'role' => User::ROLE_UMKM_OWNER,
                'email_verified_at' => now(),
            ]);

            // Create UMKM
            $umkm = Umkm::create([
                'user_id' => $user->id,
                'nama_usaha' => $data['umkm']['nama_usaha'],
                'slug' => Str::slug($data['umkm']['nama_usaha']),
                'alamat' => $data['umkm']['alamat'],
                'kontak' => $data['umkm']['kontak'],
                'deskripsi' => $data['umkm']['deskripsi'],
                'is_active' => true,
            ]);

            // Create Products
            foreach ($data['products'] as $productData) {
                $product = Product::create([
                    'umkm_id' => $umkm->id,
                    'nama' => $productData['nama'],
                    'slug' => Str::slug($productData['nama']) . '-' . Str::random(5),
                    'deskripsi' => 'Produk berkualitas dari ' . $umkm->nama_usaha,
                    'harga' => $productData['harga'],
                    'stok' => $productData['stok'],
                    'is_active' => true,
                ]);

                // Attach categories
                $product->categories()->attach($productData['categories']);

                // Create placeholder image
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/placeholder.jpg',
                    'is_primary' => true,
                ]);
            }
        }

        echo "Seeding completed!\n";
        echo "Admin: admin@example.com / password\n";
        echo "UMKM Owner: budi@example.com / password\n";
    }
}

