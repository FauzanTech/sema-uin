<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tahap 8: penyesuaian dengan situs SEMA-FSH UINAM yang sedang berjalan.
 * Rubrik Opini, penerbit dokumen (Rektor, Dekan, ...), kontak pengirim
 * aspirasi, dan penghapusan kolom "panggung" pengurus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opini', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('penulis', 120);
            $table->string('keterangan_penulis', 160)->nullable(); // jabatan / afiliasi / program studi
            $table->string('kontak_penulis', 120)->nullable();     // hanya untuk admin
            $table->string('kategori', 40)->nullable()->index();
            $table->text('ringkasan')->nullable();
            $table->longText('isi')->nullable();                   // HTML, disanitasi saat render
            $table->string('foto_path')->nullable();               // disk public, WebP
            $table->string('naskah_path')->nullable();             // disk dokumen (privat)
            $table->string('status', 10)->default('menunggu');
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('dibaca')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
        });

        Schema::table('regulasi', fn (Blueprint $table) => $table->string('penerbit', 120)->nullable()->after('nomor'));

        Schema::table('aspirasi', function (Blueprint $table) {
            $table->string('no_hp_pengirim', 20)->nullable()->after('nim_pengirim');
            $table->unsignedSmallInteger('angkatan_pengirim')->nullable()->after('no_hp_pengirim');
        });

        Schema::table('anggota', fn (Blueprint $table) => $table->dropColumn(['kutipan', 'fokus', 'fakta_unik', 'tiktok', 'linkedin']));
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->string('kutipan', 200)->nullable();
            $table->json('fokus')->nullable();
            $table->string('fakta_unik', 160)->nullable();
            $table->string('tiktok', 60)->nullable();
            $table->string('linkedin', 120)->nullable();
        });
        Schema::table('aspirasi', fn (Blueprint $table) => $table->dropColumn(['no_hp_pengirim', 'angkatan_pengirim']));
        Schema::table('regulasi', fn (Blueprint $table) => $table->dropColumn('penerbit'));
        Schema::dropIfExists('opini');
    }
};
