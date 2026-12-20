@props(['name', 'id' => null, 'options' => [], 'placeholder' => 'Pilih…'])

@php
    $id ??= 'f-'.str_replace(['.', '[', ']'], '-', $name);
    $error = $errors->has($name);
@endphp

<div class="relative">
    <select id="{{ $id }}" name="{{ $name }}"
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @else aria-describedby="{{ $id }}-hint" @endif
            {{ $attributes->class([
                'block min-h-12 w-full appearance-none rounded-2xl border bg-surface pr-11 pl-4 text-ink transition-[border-color,box-shadow] duration-200',
                'focus:border-primary focus:ring-4 focus:ring-primary-soft focus:outline-none',
                'border-bad' => $error,
                'border-line-strong' => ! $error,
            ]) }}>
        @if ($placeholder !== false)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
        {{ $slot }}
    </select>
    <x-ikon name="chevron-bawah" class="pointer-events-none absolute top-1/2 right-4 size-5 -translate-y-1/2 text-ink-muted" />
</div>
