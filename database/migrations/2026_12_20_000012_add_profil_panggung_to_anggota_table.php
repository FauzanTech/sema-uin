<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Data "panggung" pengurus: kalimat perkenalan, isu yang dikawal,
     * fakta unik, dan akun sosial tambahan untuk halaman profil.
     */
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->string('kutipan', 200)->nullable()->after('bio');
            $table->json('fokus')->nullable()->after('kutipan');
            $table->string('fakta_unik', 160)->nullable()->after('fokus');
            $table->string('tiktok', 60)->nullable()->after('instagram');
            $table->string('linkedin', 120)->nullable()->after('tiktok');
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->dropColumn(['kutipan', 'fokus', 'fakta_unik', 'tiktok', 'linkedin']);
        });
    }
};
