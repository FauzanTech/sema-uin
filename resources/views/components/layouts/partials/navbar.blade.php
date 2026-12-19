@use('App\Support\Navigasi')

@php
    $utama = Navigasi::utama();
    $aspirasi = Navigasi::aspirasi();
    $lainnya = Navigasi::lainnya();
@endphp

<header x-data="{ open: false }"
        x-on:keydown.escape.window="open = false"
        x-on:livewire:navigating.window="open = false"
        class="sticky top-0 z-40 border-b border-line bg-bg/90 backdrop-blur-md supports-[not(backdrop-filter:blur(0))]:bg-bg">
    <div class="mx-auto flex h-16 w-[min(1120px,100%-2.5rem)] items-center justify-between gap-4">

        {{-- Merek --}}
        <a href="{{ url('/') }}" wire:navigate class="flex items-center gap-3 text-ink no-underline">
            <span aria-hidden="true"
                  class="grid size-9 place-items-center rounded-[10px] bg-primary font-display text-lg font-bold text-on-primary shadow-[inset_0_-3px_0_var(--accent)]">S</span>
            <span class="leading-tight">
                <span class="block font-bold tracking-tight">SEMA UIN</span>
                <span class="block text-xs text-ink-muted">Senat Mahasiswa</span>
            </span>
        </a>

        {{-- Menu desktop --}}
        <nav aria-label="Menu utama" class="hidden lg:block">
            <ul class="flex items-center gap-1">
                @foreach ($utama as $item)
                    @php $aktif = Navigasi::aktif($item); @endphp
                    <li>
                        <a href="{{ url($item['path']) }}" wire:navigate
                           @if ($aktif) aria-current="page" @endif
                           @class([
                               'rounded-full px-3.5 py-2 text-[0.95rem] font-medium no-underline transition-colors',
                               'bg-primary-soft text-primary' => $aktif,
                               'text-ink-muted hover:bg-surface-2 hover:text-ink' => ! $aktif,
                           ])>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <x-button variant="accent" :href="url('/aspirasi')" class="hidden sm:inline-flex">Kirim Aspirasi</x-button>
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
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <nav aria-label="Menu mobile" class="grid gap-6">
                @foreach ([['Jelajahi', array_merge([['label' => 'Beranda', 'path' => '/']], $utama)], ['Aspirasi', $aspirasi], ['Lainnya', $lainnya]] as [$judul, $items])
                    <div>
                        <p class="mb-1.5 text-xs font-semibold text-ink-muted">{{ $judul }}</p>
                        <ul class="grid">
                            @foreach ($items as $item)
                                @php $aktif = Navigasi::aktif($item); @endphp
                                <li>
                                    <a href="{{ url($item['path']) }}" wire:navigate
                                       @if ($aktif) aria-current="page" @endif
                                       @class([
                                           'flex min-h-11 items-center rounded-xl px-3 font-medium no-underline',
                                           'bg-primary-soft text-primary' => $aktif,
                                           'text-ink hover:bg-surface-2' => ! $aktif,
                                       ])>{{ $item['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <x-button variant="accent" :href="url('/aspirasi')" class="mt-auto w-full">Kirim Aspirasi</x-button>
        </div>
    </div>
</header>
