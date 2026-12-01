<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredient_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('business_type')->nullable();
            $table->foreignId('umkm_id')
                ->nullable()
                ->constrained('umkms')
                ->cascadeOnDelete();
            $table->timestamps();

            // Kategori bawaan: unik untuk setiap jenis usaha.
            $table->unique(
                ['business_type', 'name'],
                'ingredient_categories_business_name_unique'
            );

            // Kategori tambahan: unik untuk setiap UMKM.
            $table->unique(
                ['umkm_id', 'name'],
                'ingredient_categories_umkm_name_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredient_categories');
    }
};