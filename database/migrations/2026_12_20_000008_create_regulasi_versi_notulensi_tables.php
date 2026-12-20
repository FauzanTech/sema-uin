<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Setiap revisi PDF regulasi disimpan; versi lama tetap bisa diunduh demi audit.
        Schema::create('regulasi_versi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regulasi_id')->constrained('regulasi')->cascadeOnDelete();
            $table->unsignedSmallInteger('nomor_versi');
            $table->string('file_path');                 // disk "dokumen", nama ULID
            $table->unsignedInteger('file_size')->default(0);
            $table->string('file_sha256', 64)->nullable();
            $table->unsignedSmallInteger('jumlah_halaman')->nullable();
            $table->text('catatan_perubahan')->nullable();
            $table->boolean('is_terkini')->default(false);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['regulasi_id', 'nomor_versi']);
            $table->index(['regulasi_id', 'is_terkini']);
        });

        // "Peraturan No. 3/2026 mencabut Peraturan No. 1/2025".
        Schema::create('regulasi_relasi', function (Blueprint $table) {
            $table->foreignId('regulasi_id')->constrained('regulasi')->cascadeOnDelete();
            $table->foreignId('terkait_id')->constrained('regulasi')->cascadeOnDelete();
            $table->string('jenis', 20); // mengubah | mencabut | merujuk
            $table->timestamps();

            $table->primary(['regulasi_id', 'terkait_id']);
        });

        Schema::create('notulensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sidang_id')->unique()->constrained('sidang')->cascadeOnDelete();
            $table->longText('isi')->nullable();               // HTML dari RichEditor (disanitasi saat render)
            $table->text('ringkasan_keputusan')->nullable();   // satu keputusan per baris
            $table->unsignedSmallInteger('hadir')->nullable();
            $table->unsignedSmallInteger('total_anggota')->nullable();
            $table->string('file_path')->nullable();           // PDF bertanda tangan, disk "dokumen"
            $table->timestamp('disahkan_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notulensi');
        Schema::dropIfExists('regulasi_relasi');
        Schema::dropIfExists('regulasi_versi');
    }
};
