<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tugas & program unggulan komisi (daftar poin) untuk halaman profil komisi.
        Schema::table('komisi', function (Blueprint $table) {
            $table->json('tugas')->nullable()->after('deskripsi');
        });

        // Halaman statis. "blok" menyimpan konten terstruktur (visi, misi, fungsi, filosofi logo, dll.)
        // supaya bisa diedit dari admin tanpa menyentuh kode.
        Schema::create('halaman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->longText('isi')->nullable();
            $table->json('blok')->nullable();
            $table->timestamps();
        });

        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori', 20);
            $table->text('ringkasan')->nullable();
            $table->longText('isi');
            $table->string('cover_path')->nullable();     // disk public, WebP
            $table->string('cover_alt')->nullable();
            $table->string('status', 10)->default('draf');
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('dibaca')->default(0);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index('kategori');

            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->fullText(['judul', 'ringkasan']);
            }
        });

        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->date('tanggal');
            $table->text('deskripsi')->nullable();
            $table->foreignId('sidang_id')->nullable()->constrained('sidang')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('galeri_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('galeri_id')->constrained('galeri')->cascadeOnDelete();
            $table->string('path');             // disk public, WebP
            $table->string('alt_text');         // wajib demi aksesibilitas
            $table->string('caption')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['galeri_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri_foto');
        Schema::dropIfExists('galeri');
        Schema::dropIfExists('berita');
        Schema::dropIfExists('halaman');

        Schema::table('komisi', function (Blueprint $table) {
            $table->dropColumn('tugas');
        });
    }
};
