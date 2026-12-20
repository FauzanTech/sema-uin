<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sidang', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('jenis', 30);
            $table->foreignId('periode_id')->constrained('periode')->restrictOnDelete();
            $table->foreignId('komisi_id')->nullable()->constrained('komisi')->nullOnDelete();
            $table->dateTime('mulai_at')->index();
            $table->dateTime('selesai_at')->nullable();
            $table->string('lokasi');
            $table->text('agenda')->nullable();
            $table->string('status', 20)->default('dijadwalkan');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'mulai_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sidang');
    }
};
