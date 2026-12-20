<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulasi', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 20)->index();
            $table->string('nomor', 60)->nullable();
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->string('status', 20)->default('draf');
            $table->date('tanggal_ditetapkan')->nullable();
            $table->foreignId('komisi_id')->nullable()->constrained('komisi')->nullOnDelete();
            $table->foreignId('sidang_id')->nullable()->constrained('sidang')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('jumlah_unduh')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'jenis', 'tahun']);

            // SQLite (test) tidak mendukung FULLTEXT; pencarian punya fallback LIKE.
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->fullText(['judul', 'ringkasan']);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regulasi');
    }
};
