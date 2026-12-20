{{-- Paginasi Livewire sesuai desain (dipakai: $items->links('pagination.sema')). --}}
@if ($paginator->hasPages())
    @php $nama = $paginator->getPageName(); @endphp
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-ink-muted">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>

        <ul class="flex items-center gap-1.5">
            <li>
                <button type="button" wire:click="previousPage('{{ $nama }}')" x-on:click="window.scrollTo({ top: 0 })" @disabled($paginator->onFirstPage())
                        class="inline-grid size-10 place-items-center rounded-full border border-line-strong bg-surface text-ink hover:bg-surface-2 disabled:opacity-40">
                    <span class="sr-only">Sebelumnya</span><x-ikon name="chevron-kiri" class="size-4" />
                </button>
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-1 text-ink-muted" aria-hidden="true">…</li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="{{ abs($page - $paginator->currentPage()) > 1 && ! in_array($page, [1, $paginator->lastPage()]) ? 'hidden sm:block' : '' }}">
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-grid size-10 place-items-center rounded-full bg-primary font-semibold text-on-primary">{{ $page }}</span>
                            @else
                                <button type="button" wire:click="gotoPage({{ $page }}, '{{ $nama }}')" x-on:click="window.scrollTo({ top: 0 })"
                                        class="inline-grid size-10 place-items-center rounded-full font-semibold text-ink hover:bg-surface-2">
                                    <span class="sr-only">Halaman </span>{{ $page }}
                                </button>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                <button type="button" wire:click="nextPage('{{ $nama }}')" x-on:click="window.scrollTo({ top: 0 })" @disabled(! $paginator->hasMorePages())
                        class="inline-grid size-10 place-items-center rounded-full border border-line-strong bg-surface text-ink hover:bg-surface-2 disabled:opacity-40">
                    <span class="sr-only">Berikutnya</span><x-ikon name="chevron-kanan" class="size-4" />
                </button>
            </li>
        </ul>
    </nav>
@endif
