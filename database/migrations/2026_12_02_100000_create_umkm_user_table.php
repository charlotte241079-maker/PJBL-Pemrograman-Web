<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('umkm_user')) {
            Schema::create('umkm_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('umkm_id')->constrained('umkms')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'umkm_id']);
            });
            $users = DB::table('users')->whereNotNull('umkm_id')->get();
            foreach ($users as $u) {
                DB::table('umkm_user')->insertOrIgnore([
                    'user_id' => $u->id, 'umkm_id' => $u->umkm_id,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }
    public function down(): void {
        Schema::dropIfExists('umkm_user');
    }
};
