<div class="grid grid-cols-2 gap-px overflow-hidden rounded-card border border-line bg-line lg:grid-cols-4" aria-busy="true">
    <span class="sr-only">Memuat statistik…</span>
    @for ($i = 0; $i < 4; $i++)
        <div class="bg-surface p-6 sm:p-8">
            <x-skeleton class="h-12 w-28" />
            <x-skeleton class="mt-4 h-4 w-32" />
        </div>
    @endfor
    <div class="col-span-full bg-surface px-6 py-3 sm:px-8"><x-skeleton class="h-4 w-48" /></div>
</div>
