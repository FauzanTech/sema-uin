@props(['name', 'id' => null, 'ikon' => null])

@php
    $id ??= 'f-'.str_replace(['.', '[', ']'], '-', $name);
    $error = $errors->has($name);
@endphp

<div class="relative">
    @if ($ikon)
        <x-ikon :name="$ikon" class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-ink-muted" />
    @endif
    <input id="{{ $id }}" name="{{ $name }}"
           @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @else aria-describedby="{{ $id }}-hint" @endif
           {{ $attributes->merge(['type' => 'text'])->class([
               'block min-h-12 w-full rounded-2xl border bg-surface px-4 text-ink placeholder:text-ink-muted/70 transition-[border-color,box-shadow] duration-200',
               'focus:border-primary focus:ring-4 focus:ring-primary-soft focus:outline-none',
               'pl-12' => $ikon,
               'border-bad' => $error,
               'border-line-strong' => ! $error,
           ]) }}>
</div>
