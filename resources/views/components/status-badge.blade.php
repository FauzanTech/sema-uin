{{-- Menerima enum yang punya label() & color(): StatusAspirasi, StatusRegulasi, StatusSidang. --}}
@props(['status'])

<x-badge :variant="$status->color()" {{ $attributes }}>{{ $status->label() }}</x-badge>
