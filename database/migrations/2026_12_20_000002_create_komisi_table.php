<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komisi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('singkatan', 10);
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();
        });

        // Admin Komisi terikat ke satu komisi (dasar AspirasiPolicy, Tahap 6).
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('komisi_id')->nullable()->after('email')->constrained('komisi')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('komisi_id');
        });

        Schema::dropIfExists('komisi');
    }
};
