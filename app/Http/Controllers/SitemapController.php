<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Komisi;
use App\Models\Opini;
use App\Models\Regulasi;
use App\Models\Sidang;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * sitemap.xml, di-cache 1 jam. Kode tiket aspirasi TIDAK pernah dimuat;
 * aspirasi publik memakai public_id (ULID).
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $url = collect([
                ['loc' => url('/'), 'freq' => 'daily', 'prio' => '1.0'],
                ...collect(['/tentang', '/struktur', '/aspirasi', '/aspirasi/ditindaklanjuti', '/program', '/opini', '/opini/kirim', '/regulasi', '/sidang', '/pengawasan', '/berita', '/rekrutmen', '/galeri', '/kontak'])
                    ->map(fn ($p) => ['loc' => url($p), 'freq' => 'weekly', 'prio' => '0.8']),
            ]);

            Komisi::query()->get(['slug', 'updated_at'])->each(fn ($k) => $url->push(['loc' => url('/komisi/'.$k->slug), 'mod' => $k->updated_at, 'prio' => '0.6']));
            Regulasi::query()->publik()->get(['slug', 'updated_at'])->each(fn ($r) => $url->push(['loc' => url('/regulasi/'.$r->slug), 'mod' => $r->updated_at, 'prio' => '0.7']));
            Sidang::query()->terbit()->get(['slug', 'updated_at'])->each(fn ($s) => $url->push(['loc' => url('/sidang/'.$s->slug), 'mod' => $s->updated_at, 'prio' => '0.5']));
            Berita::query()->terbit()->get(['slug', 'updated_at'])->each(fn ($b) => $url->push(['loc' => url('/berita/'.$b->slug), 'mod' => $b->updated_at, 'prio' => '0.6']));
            Opini::query()->terbit()->get(['slug', 'updated_at'])->each(fn ($o) => $url->push(['loc' => url('/opini/'.$o->slug), 'mod' => $o->updated_at, 'prio' => '0.6']));
            Galeri::query()->terbit()->get(['slug', 'updated_at'])->each(fn ($g) => $url->push(['loc' => url('/galeri/'.$g->slug), 'mod' => $g->updated_at, 'prio' => '0.4']));
            Aspirasi::query()->publik()->get(['public_id', 'status_changed_at'])->each(fn ($a) => $url->push(['loc' => url('/aspirasi/ditindaklanjuti/'.$a->public_id), 'mod' => $a->status_changed_at, 'prio' => '0.5']));

            return view('sitemap', ['url' => $url])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
