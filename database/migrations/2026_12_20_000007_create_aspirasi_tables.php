<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_aspirasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->foreignId('komisi_default_id')->nullable()->constrained('komisi')->nullOnDelete();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Anonimitas: TIDAK ada kolom IP / hash IP / user agent di tabel ini.
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 20)->unique();
            $table->ulid('public_id')->unique();
            $table->foreignId('kategori_id')->constrained('kategori_aspirasi')->restrictOnDelete();
            $table->foreignId('fakultas_id')->nullable()->constrained('fakultas')->nullOnDelete();
            $table->foreignId('komisi_id')->nullable()->constrained('komisi')->restrictOnDelete();
            $table->string('judul');
            $table->text('isi');
            $table->boolean('is_anonim')->default(true);
            $table->string('nama_pengirim')->nullable();
            $table->string('email_pengirim')->nullable();
            $table->string('nim_pengirim', 30)->nullable();
            $table->string('status', 20)->default('diterima')->index();
            $table->boolean('is_publik')->default(false);
            $table->text('ringkasan_publik')->nullable();
            $table->timestamp('status_changed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['komisi_id', 'status']);
            $table->index(['is_publik', 'status_changed_at']);
            $table->index('created_at');
        });

        Schema::create('aspirasi_riwayat_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->string('status_dari', 20)->nullable();
            $table->string('status_ke', 20);
            $table->string('keterangan_publik')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->index(['aspirasi_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasi_riwayat_status');
        Schema::dropIfExists('aspirasi');
        Schema::dropIfExists('kategori_aspirasi');
    }
};
