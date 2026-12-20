{{--
    Perangkap bot: field yang tidak terlihat manusia (di luar layar, bukan display:none
    supaya bot tetap mengisinya). Diisi = kiriman dibuang diam-diam.
--}}
@props(['model' => 'situs_web'])

<div aria-hidden="true" class="absolute -left-[9999px] h-px w-px overflow-hidden">
    <label for="hp-{{ $model }}">Jangan diisi bila kamu manusia</label>
    <input type="text" id="hp-{{ $model }}" name="{{ $model }}" wire:model="{{ $model }}" tabindex="-1" autocomplete="off">
</div>
