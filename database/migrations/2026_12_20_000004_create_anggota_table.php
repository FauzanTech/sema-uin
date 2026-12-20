<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->foreignId('fakultas_id')->nullable()->constrained('fakultas')->nullOnDelete();
            $table->string('prodi')->nullable();
            $table->unsignedSmallInteger('angkatan')->nullable();
            $table->string('foto_path')->nullable(); // disk public, WebP
            $table->text('bio')->nullable();
            $table->string('instagram', 60)->nullable();
            $table->timestamps();
        });

        Schema::create('keanggotaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->cascadeOnDelete();
            $table->foreignId('periode_id')->constrained('periode')->restrictOnDelete();
            $table->foreignId('komisi_id')->nullable()->constrained('komisi')->restrictOnDelete();
            $table->string('jabatan', 30);
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();

            $table->unique(['anggota_id', 'periode_id']);
            $table->index(['periode_id', 'komisi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keanggotaan');
        Schema::dropIfExists('anggota');
    }
};
