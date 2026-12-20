<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 20);              // 2026/2027
            $table->string('slug', 20)->unique();    // 2026-2027 (dipakai di ?periode=)
            $table->string('tema')->nullable();      // tagline kepengurusan
            $table->date('mulai');
            $table->date('selesai');
            $table->boolean('is_aktif')->default(false)->index();
            $table->text('sambutan_ketua')->nullable();
            $table->string('foto_bersama_path')->nullable();    // disk public, WebP
            $table->string('foto_bersama_caption')->nullable(); // juga dipakai sebagai alt text
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode');
    }
};
