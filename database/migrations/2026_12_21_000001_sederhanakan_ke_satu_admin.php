<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Panel admin disederhanakan menjadi satu akun admin tanpa role.
 * Untuk database yang sudah pernah dimigrasi dengan versi multi-role:
 * buang kolom users.komisi_id dan tabel spatie/laravel-permission.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'komisi_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('komisi_id');
            });
        }

        foreach (['role_has_permissions', 'model_has_roles', 'model_has_permissions', 'roles', 'permissions'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan: sistem role sudah dihapus dari kode.
    }
};
