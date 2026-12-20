{{--
    Pembungkus field: label, hint, pesan error, dan aria-describedby.
    <x-form.field name="form.judul" label="Judul" hint="..." :wajib="true"> <x-form.input ... /> </x-form.field>
--}}
@props([
    'name',
    'label' => null,
    'hint' => null,
    'wajib' => false,
    'id' => null,
])

@php
    $id ??= 'f-'.str_replace(['.', '[', ']'], '-', $name);
@endphp

<div {{ $attributes->class('grid gap-1.5') }}>
    @if ($label)
        <label for="{{ $id }}" class="text-[0.95rem] font-semibold">
            {{ $label }}
            @if ($wajib)
                <span class="text-bad" aria-hidden="true">*</span><span class="sr-only">(wajib)</span>
            @else
                <span class="text-sm font-normal text-ink-muted">(opsional)</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-sm text-ink-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="flex items-start gap-1.5 text-sm font-medium text-bad" role="alert">
            <x-ikon name="peringatan" class="mt-0.5 size-4" /> {{ $message }}
        </p>
    @enderror
</div>
