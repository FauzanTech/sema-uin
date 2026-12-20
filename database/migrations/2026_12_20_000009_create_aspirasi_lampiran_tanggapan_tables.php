<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nama file asli TIDAK disimpan (bisa memuat nama pengirim).
        Schema::create('aspirasi_lampiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->string('file_path');   // disk "dokumen", nama ULID, EXIF gambar dibuang
            $table->string('mime', 80);
            $table->unsignedInteger('size')->default(0);
            $table->timestamps();
        });

        // tipe: internal (hanya admin) | publik (tampil di lacak tiket & halaman publik).
        Schema::create('aspirasi_tanggapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipe', 10)->default('internal');
            $table->text('isi');
            $table->timestamps();

            $table->index(['aspirasi_id', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasi_tanggapan');
        Schema::dropIfExists('aspirasi_lampiran');
    }
};
