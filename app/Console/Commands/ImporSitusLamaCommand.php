<?php

namespace App\Console\Commands;

use App\Actions\Impor\ImporSitusLama;
use Illuminate\Console\Command;

class ImporSitusLamaCommand extends Command
{
    protected $signature = 'sema:impor
        {--hanya= : Bagian tertentu, dipisah koma (organisasi,aspirasi,dokumen,berita,opini)}
        {--tanpa-berkas : Hanya teks, tanpa mengunduh foto & PDF}';

    protected $description = 'Impor berita, opini, dokumen, pengurus, dan bank aspirasi dari situs semafsh-uinam.com yang lama';

    public function handle(ImporSitusLama $impor): int
    {
        $bagian = $this->option('hanya') ? array_map('trim', explode(',', $this->option('hanya'))) : ImporSitusLama::BAGIAN;

        if ($asing = array_diff($bagian, ImporSitusLama::BAGIAN)) {
            $this->error('Bagian tidak dikenal: '.implode(', ', $asing));

            return self::FAILURE;
        }

        $impor->handle($bagian, ! $this->option('tanpa-berkas'), fn (string $p) => $this->info($p));

        foreach ($impor->gagal as $g) {
            $this->warn('Berkas dilewati: '.$g);
        }

        return $impor->gagal ? self::FAILURE : self::SUCCESS;
    }
}
