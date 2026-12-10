<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->renameLegacyCategory('Eletronik', 'Elektronik dan Aksesori');
        $this->renameLegacyCategory('Pakaian', 'Fashion dan Aksesori');

        $categories = [
            'Perlengkapan Kuliah' => [
                'Buku pelajaran dan buku referensi',
                'Modul dan catatan kuliah',
                'Alat tulis',
                'Kalkulator',
                'Tas kuliah',
                'Perlengkapan praktikum',
            ],
            'Elektronik dan Aksesori' => [
                'Laptop dan aksesori',
                'Smartphone dan tablet',
                'Keyboard dan mouse',
                'Headset',
                'Lampu dan kipas',
                'Printer dan aksesori',
            ],
            'Fashion dan Aksesori' => [
                'Pakaian',
                'Sepatu dan sandal',
                'Tas',
                'Topi dan aksesori',
                'Jam dan aksesori',
            ],
            'Kebutuhan Kamar Kos' => [
                'Lemari pakaian',
                'Meja dan kursi',
                'Kasur dan perlengkapan tidur',
                'Rak barang',
                'Gantungan pakaian',
            ],
            'Rumah Tangga dan Dapur' => [
                'Rice cooker',
                'Setrika',
                'Ketel listrik',
                'Peralatan makan',
                'Peralatan masak',
                'Penyimpanan makanan',
            ],
            'Olahraga dan Hobi' => [
                'Alat olahraga',
                'Perlengkapan musik',
                'Game dan konsol',
                'Seni dan kerajinan',
                'Buku dan koleksi',
            ],
            'Kendaraan dan Aksesori' => [
                'Sepeda',
                'Helm dan keselamatan',
                'Aksesori sepeda',
                'Aksesori kendaraan',
            ],
        ];

        foreach ($categories as $parentName => $children) {
            $parent = Category::firstOrCreate([
                'parent_id' => null,
                'nama' => $parentName,
            ]);

            foreach ($children as $childName) {
                Category::firstOrCreate([
                    'parent_id' => $parent->id,
                    'nama' => $childName,
                ]);
            }
        }
    }

    private function renameLegacyCategory(string $oldName, string $newName): void
    {
        $legacyCategory = Category::whereNull('parent_id')
            ->where('nama', $oldName)
            ->first();

        $canonicalCategoryExists = Category::whereNull('parent_id')
            ->where('nama', $newName)
            ->exists();

        if ($legacyCategory && ! $canonicalCategoryExists) {
            $legacyCategory->update(['nama' => $newName]);
        }
    }
}
