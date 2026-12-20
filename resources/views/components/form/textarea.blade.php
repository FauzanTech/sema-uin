@props(['name', 'id' => null, 'maks' => null])

@php
    $id ??= 'f-'.str_replace(['.', '[', ']'], '-', $name);
    $error = $errors->has($name);
    $model = $attributes->wire('model')->value();
@endphp

<div class="relative" @if ($maks && $model) x-data="{ n: ($wire.{{ $model }} ?? '').length }" @endif>
    <textarea id="{{ $id }}" name="{{ $name }}"
              @if ($maks) maxlength="{{ $maks }}" @if ($model) x-on:input="n = $el.value.length" @endif @endif
              @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @else aria-describedby="{{ $id }}-hint" @endif
              {{ $attributes->merge(['rows' => 6])->class([
                  'block w-full resize-y rounded-2xl border bg-surface px-4 py-3 leading-relaxed text-ink placeholder:text-ink-muted/70 transition-[border-color,box-shadow] duration-200',
                  'focus:border-primary focus:ring-4 focus:ring-primary-soft focus:outline-none',
                  'border-bad' => $error,
                  'border-line-strong' => ! $error,
              ]) }}></textarea>
    @if ($maks && $model)
        <p class="pointer-events-none absolute right-4 bottom-3 rounded-full bg-surface/90 px-2 font-mono text-xs text-ink-muted" aria-live="polite">
            <span x-text="n">0</span>/{{ $maks }}
        </p>
    @endif
</div>
