<?php

namespace Database\Seeders;

use App\Models\IngredientCategory;
use Illuminate\Database\Seeder;

class IngredientCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Kuliner' => [
                'Bahan Pokok',
                'Bahan Kering',
                'Bumbu',
                'Pemanis',
                'Protein',
                'Produk Susu',
                'Minyak',
                'Minuman',
                'Kemasan',
            ],

            'Fashion' => [
                'Kain',
                'Benang',
                'Aksesori',
                'Bahan Pendukung',
                'Perlengkapan',
            ],

            'Jasa' => [
                'Peralatan',
                'Perlengkapan',
                'Bahan Operasional',
            ],
        ];

        foreach ($categories as $businessType => $names) {
            foreach ($names as $name) {
                IngredientCategory::firstOrCreate([
                    'name' => $name,
                    'business_type' => $businessType,
                    'umkm_id' => null,
                ]);
            }
        }
    }
}