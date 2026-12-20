<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->restrictOnDelete();
            $table->string('jenis', 20); // pengawasan_bem | kinerja_sema | lpj
            $table->string('judul');
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('semester')->nullable();
            $table->text('ringkasan')->nullable();
            $table->string('file_path')->nullable();   // disk "dokumen"
            $table->unsignedInteger('jumlah_unduh')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['periode_id', 'jenis']);
        });

        Schema::create('pengawasan_proker', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->restrictOnDelete();
            $table->foreignId('laporan_kinerja_id')->nullable()->constrained('laporan_kinerja')->nullOnDelete();
            $table->string('lembaga')->default('BEM Universitas');
            $table->string('bidang')->nullable();      // kementerian / bidang di eksekutif
            $table->string('nama_program');
            $table->string('status', 20);              // berjalan | sesuai | terlambat | tidak_terlaksana
            $table->unsignedTinyInteger('progres')->default(0);
            $table->text('catatan_publik')->nullable();
            $table->timestamps();

            $table->index(['periode_id', 'status']);
        });

        Schema::create('rekrutmen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->restrictOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->json('persyaratan')->nullable();
            $table->dateTime('buka_at');
            $table->dateTime('tutup_at');
            $table->timestamps();

            $table->index(['buka_at', 'tutup_at']);
        });

        Schema::create('pendaftar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekrutmen_id')->constrained('rekrutmen')->cascadeOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('nim', 30);
            $table->string('email');
            $table->string('no_hp', 20);
            $table->foreignId('fakultas_id')->nullable()->constrained('fakultas')->nullOnDelete();
            $table->string('prodi');
            $table->unsignedSmallInteger('angkatan');
            $table->foreignId('pilihan_komisi_1_id')->constrained('komisi')->restrictOnDelete();
            $table->foreignId('pilihan_komisi_2_id')->nullable()->constrained('komisi')->nullOnDelete();
            $table->text('motivasi');
            $table->text('pengalaman')->nullable();
            $table->string('cv_path')->nullable();      // disk "dokumen"
            $table->string('status', 20)->default('baru');
            $table->text('catatan_panitia')->nullable();
            $table->timestamps();

            $table->unique(['rekrutmen_id', 'nim']);
            $table->index('status');
        });

        Schema::create('pesan_kontak', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('subjek');
            $table->text('pesan');
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_kontak');
        Schema::dropIfExists('pendaftar');
        Schema::dropIfExists('rekrutmen');
        Schema::dropIfExists('pengawasan_proker');
        Schema::dropIfExists('laporan_kinerja');
    }
};
