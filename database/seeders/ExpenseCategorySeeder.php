<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Bahan Baku',
            'Operasional',
            'Transportasi',
            'Listrik dan Air',
            'Sewa Tempat',
            'Lainnya',
        ];

        foreach ($categories as $category) {
            ExpenseCategory::firstOrCreate([
                'umkm_id' => null,
                'name' => $category,
            ]);
        }
    }
}
