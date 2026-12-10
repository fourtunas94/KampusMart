<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $seller = User::firstOrCreate(
            ['email' => 'demo-seller@kampusmart.invalid'],
            [
                'nama_lengkap' => 'KampusMart - Contoh Katalog',
                'jenis_pengguna' => 'umum',
                'nim' => null,
                'program_studi' => null,
                'nomor_hp' => '0800000000',
                'password' => Hash::make(Str::random(64)),
                'foto_ktm' => null,
                'status_akun' => 'disetujui',
                'is_polmed' => false,
                'has_paid_registration_fee' => false,
            ]
        );

        $products = [
            [
                'name' => 'Buku Dasar Pemrograman',
                'parent' => 'Perlengkapan Kuliah',
                'category' => 'Buku pelajaran dan buku referensi',
                'condition' => 'bekas_baik',
                'price' => 65000,
                'stock' => 2,
            ],
            [
                'name' => 'Modul Matematika Teknik',
                'parent' => 'Perlengkapan Kuliah',
                'category' => 'Modul dan catatan kuliah',
                'condition' => 'bekas_sangat_baik',
                'price' => 35000,
                'stock' => 3,
            ],
            [
                'name' => 'Kalkulator Ilmiah',
                'parent' => 'Perlengkapan Kuliah',
                'category' => 'Kalkulator',
                'condition' => 'seperti_baru',
                'price' => 95000,
                'stock' => 1,
            ],
            [
                'name' => 'Tas Ransel Kuliah',
                'parent' => 'Fashion dan Aksesori',
                'category' => 'Tas',
                'condition' => 'bekas_sangat_baik',
                'price' => 120000,
                'stock' => 2,
            ],
            [
                'name' => 'Laptop 14 Inci',
                'parent' => 'Elektronik dan Aksesori',
                'category' => 'Laptop dan aksesori',
                'condition' => 'bekas_baik',
                'price' => 3250000,
                'stock' => 1,
            ],
            [
                'name' => 'Mouse Nirkabel',
                'parent' => 'Elektronik dan Aksesori',
                'category' => 'Keyboard dan mouse',
                'condition' => 'seperti_baru',
                'price' => 75000,
                'stock' => 2,
            ],
            [
                'name' => 'Headset Kabel',
                'parent' => 'Elektronik dan Aksesori',
                'category' => 'Headset',
                'condition' => 'bekas_sangat_baik',
                'price' => 85000,
                'stock' => 2,
            ],
            [
                'name' => 'Lampu Belajar LED',
                'parent' => 'Elektronik dan Aksesori',
                'category' => 'Lampu dan kipas',
                'condition' => 'seperti_baru',
                'price' => 60000,
                'stock' => 3,
            ],
            [
                'name' => 'Rice Cooker Mini',
                'parent' => 'Rumah Tangga dan Dapur',
                'category' => 'Rice cooker',
                'condition' => 'bekas_sangat_baik',
                'price' => 140000,
                'stock' => 1,
            ],
            [
                'name' => 'Setrika Ringan',
                'parent' => 'Rumah Tangga dan Dapur',
                'category' => 'Setrika',
                'condition' => 'bekas_baik',
                'price' => 80000,
                'stock' => 2,
            ],
            [
                'name' => 'Rak Serbaguna Kamar Kos',
                'parent' => 'Kebutuhan Kamar Kos',
                'category' => 'Rak barang',
                'condition' => 'bekas_sangat_baik',
                'price' => 110000,
                'stock' => 1,
            ],
            [
                'name' => 'Sepatu Kasual',
                'parent' => 'Fashion dan Aksesori',
                'category' => 'Sepatu dan sandal',
                'condition' => 'bekas_baik',
                'price' => 135000,
                'stock' => 1,
            ],
        ];

        foreach ($products as $item) {
            $parent = Category::whereNull('parent_id')
                ->where('nama', $item['parent'])
                ->firstOrFail();
            $category = Category::where('parent_id', $parent->id)
                ->where('nama', $item['category'])
                ->firstOrFail();

            Product::firstOrCreate(
                [
                    'seller_id' => $seller->id,
                    'nama_produk' => $item['name'],
                ],
                [
                    'category_id' => $category->id,
                    'deskripsi' => 'Produk contoh untuk menampilkan katalog saat toko baru diluncurkan. Ini bukan barang yang benar-benar dijual.',
                    'kondisi' => $item['condition'],
                    'harga_awal' => $item['price'],
                    'stok' => $item['stock'],
                    'is_negotiable' => false,
                    'metode_penyerahan' => 'keduanya',
                    'pernyataan_jujur' => true,
                    'status' => 'tersedia',
                    'is_demo' => true,
                ]
            );
        }
    }
}
