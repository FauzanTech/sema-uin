@use('App\Support\Navigasi')

@php
    $grup = Navigasi::grup();
    $tunggal = Navigasi::tunggal();
@endphp

{{--
    Navbar mengambang berbentuk pil + mega menu (desktop), drawer (mobile).
    Mega menu dibuka dengan klik/Enter (bukan hover saja) supaya bisa dipakai
    lewat keyboard dan layar sentuh. Esc / klik di luar / pindah halaman = tutup.
--}}
<header x-data="{ open: false, menu: null }"
        x-on:keydown.escape.window="open = false; menu = null"
        x-on:livewire:navigating.window="open = false; menu = null"
        x-on:click.outside="menu = null"
        class="sticky top-0 z-40 px-3 pt-3 sm:px-4">
    <div class="relative mx-auto w-[min(1180px,100%)]">
        <div class="flex h-16 items-center justify-between gap-3 rounded-full border border-line bg-surface/85 py-2 pr-2 pl-3 shadow-card backdrop-blur-md supports-[not(backdrop-filter:blur(0))]:bg-surface sm:pl-4">

            {{-- Merek --}}
            <a href="{{ url('/') }}" wire:navigate class="flex items-center gap-3 text-ink no-underline" aria-label="{{ config('sema.nama') }}, ke beranda">
                <span aria-hidden="true"
                      class="grid size-10 place-items-center rounded-full bg-primary font-display text-lg font-bold text-on-primary shadow-[inset_0_-3px_0_var(--accent)]">S</span>
                <span class="leading-tight">
                    <span class="block font-bold tracking-tight">{{ config('sema.nama_pendek') }}</span>
                    <span class="block text-xs text-ink-muted">Senat Mahasiswa</span>
                </span>
            </a>

            {{-- Menu desktop --}}
            <nav aria-label="Menu utama" class="hidden lg:block">
                <ul class="flex items-center gap-0.5">
                    <li>
                        @php $aktif = Navigasi::aktif(['path' => '/']); @endphp
                        <a href="{{ url('/') }}" wire:navigate @if ($aktif) aria-current="page" @endif
                           @class(['inline-flex min-h-10 items-center rounded-full px-3.5 text-[0.95rem] font-medium no-underline transition-colors',
                                   'bg-primary-soft text-primary' => $aktif, 'text-ink-muted hover:bg-surface-2 hover:text-ink' => ! $aktif])>Beranda</a>
                    </li>
                    @foreach ($grup as $i => $g)
                        @php $aktif = Navigasi::grupAktif($g); @endphp
                        <li>
                            <button type="button"
                                    x-on:click="menu = menu === {{ $i }} ? null : {{ $i }}"
                                    x-on:mouseenter="if (menu !== null) menu = {{ $i }}"
                                    x-bind:aria-expanded="(menu === {{ $i }}).toString()" aria-expanded="false"
                                    aria-controls="mega-{{ $i }}"
                                    @class(['inline-flex min-h-10 items-center gap-1 rounded-full px-3.5 text-[0.95rem] font-medium transition-colors',
                                            'bg-primary-soft text-primary' => $aktif, 'text-ink-muted hover:bg-surface-2 hover:text-ink' => ! $aktif])
                                    x-bind:class="menu === {{ $i }} && '!bg-surface-2 !text-ink'">
                                {{ $g['label'] }}
                                <x-ikon name="chevron-bawah" class="size-4 transition-transform duration-200" x-bind:class="menu === {{ $i }} && 'rotate-180'" />
                            </button>
                        </li>
                    @endforeach
                    @foreach ($tunggal as $item)
                        @php $aktif = Navigasi::aktif($item); @endphp
                        <li>
                            <a href="{{ url($item['path']) }}" wire:navigate @if ($aktif) aria-current="page" @endif
                               @class(['inline-flex min-h-10 items-center rounded-full px-3.5 text-[0.95rem] font-medium no-underline transition-colors',
                                       'bg-primary-soft text-primary' => $aktif, 'text-ink-muted hover:bg-surface-2 hover:text-ink' => ! $aktif])>{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center gap-2">
                <span class="hidden sm:contents"><x-button variant="accent" :href="url('/aspirasi')"><x-ikon name="megafon" /> Kirim Aspirasi</x-button></span>
                <x-theme-toggle />

                <button type="button"
                        class="inline-grid size-11 place-items-center rounded-full border border-line-strong bg-surface text-ink lg:hidden"
                        x-on:click="open = true"
                        aria-controls="menu-mobile"
                        x-bind:aria-expanded="open.toString()"
                        aria-expanded="false">
                    <span class="sr-only">Buka menu</span>
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                </button>
            </div>
        </div>

        {{-- Panel mega menu --}}
        @foreach ($grup as $i => $g)
            <div id="mega-{{ $i }}" x-cloak x-show="menu === {{ $i }}"
                 x-transition:enter="transition duration-200 ease-(--ease-out)" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="absolute inset-x-0 top-full mt-2 hidden lg:block">
                <div class="grid grid-cols-[15rem_1fr_17rem] gap-2 rounded-[1.75rem] border border-line bg-surface p-2 shadow-card">
                    <div class="p-5">
                        <p class="text-xs font-bold tracking-wide text-accent-ink">{{ $g['label'] }}</p>
                        <p class="mt-2 font-display text-2xl font-semibold leading-tight">{{ $g['judul'] }}</p>
                        <p class="mt-2 text-sm text-ink-muted">{{ $g['deskripsi'] }}</p>
                    </div>
                    <ul class="grid content-start gap-1 py-2">
                        @foreach ($g['items'] as $item)
                            @php $aktif = Navigasi::aktif($item); @endphp
                            <li>
                                <a href="{{ url($item['path']) }}" wire:navigate @if ($aktif) aria-current="page" @endif
                                   class="group flex items-start gap-3 rounded-2xl p-3 no-underline transition-colors hover:bg-surface-2 {{ $aktif ? 'bg-primary-soft' : '' }}">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary transition-colors group-hover:bg-primary group-hover:text-on-primary">
                                        <x-ikon :name="$item['ikon']" class="size-5" />
                                    </span>
                                    <span class="leading-snug">
                                        <span class="block font-semibold text-ink">{{ $item['label'] }}</span>
                                        <span class="block text-sm text-ink-muted">{{ $item['deskripsi'] }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ url($g['sorotan']['path']) }}" wire:navigate
                       class="group relative flex flex-col justify-end overflow-hidden rounded-[1.4rem] bg-primary p-5 text-on-primary no-underline">
                        <span aria-hidden="true" class="absolute -top-10 -right-10 size-40 rounded-full border-2 border-accent/60"></span>
                        <span aria-hidden="true" class="absolute -top-4 -right-16 size-40 rounded-full border border-accent/30"></span>
                        <span class="relative text-xs font-bold tracking-wide text-accent">Sorotan</span>
                        <span class="relative mt-1 font-display text-xl font-semibold">{{ $g['sorotan']['label'] }}</span>
                        <span class="relative mt-2 text-sm opacity-90">{{ $g['sorotan']['teks'] }}</span>
                        <span class="relative mt-4 inline-flex items-center gap-1 text-sm font-semibold">Buka <x-ikon name="panah-kanan" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Drawer mobile --}}
    <div class="lg:hidden">
        <div x-cloak x-show="open"
             x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             x-on:click="open = false"
             class="fixed inset-0 z-40 h-dvh bg-black/40"
             aria-hidden="true"></div>

        <div id="menu-mobile"
             role="dialog" aria-modal="true" aria-label="Menu navigasi"
             x-cloak x-show="open"
             x-trap.noscroll.inert="open"
             x-transition:enter="transition duration-300 ease-(--ease-out)" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="fixed inset-y-0 right-0 z-50 flex h-dvh w-[min(22rem,88vw)] flex-col overflow-y-auto border-l border-line bg-surface p-5 shadow-card">

            <div class="mb-6 flex items-center justify-between">
                <span class="font-display text-xl font-semibold">Menu</span>
                <button type="button" x-on:click="open = false"
                        class="inline-grid size-11 place-items-center rounded-full text-ink hover:bg-surface-2">
                    <span class="sr-only">Tutup menu</span>
                    <x-ikon name="silang" />
                </button>
            </div>

            <nav aria-label="Menu mobile" class="grid gap-6">
                @foreach (array_merge([['label' => 'Jelajahi', 'items' => array_merge([['label' => 'Beranda', 'path' => '/', 'ikon' => 'kompas']], array_map(fn ($t) => $t + ['ikon' => $t['path'] === '/berita' ? 'berita' : 'surat'], $tunggal))]], $grup) as $g)
                    <div>
                        <p class="mb-1.5 text-xs font-semibold text-ink-muted">{{ $g['label'] }}</p>
                        <ul class="grid">
                            @foreach ($g['items'] as $item)
                                @php $aktif = Navigasi::aktif($item); @endphp
                                <li>
                                    <a href="{{ url($item['path']) }}" wire:navigate
                                       @if ($aktif) aria-current="page" @endif
                                       @class([
                                           'flex min-h-11 items-center gap-3 rounded-xl px-3 font-medium no-underline',
                                           'bg-primary-soft text-primary' => $aktif,
                                           'text-ink hover:bg-surface-2' => ! $aktif,
                                       ])><x-ikon :name="$item['ikon']" class="size-4 text-ink-muted" /> {{ $item['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <x-button variant="accent" :href="url('/aspirasi')" class="mt-8 w-full">Kirim Aspirasi</x-button>
        </div>
    </div>
</header>
