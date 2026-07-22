{{--
    Exemplo de componente do futuro catálogo — ilustra como consumir
    tokens/utilities.css a partir de um Blade Component.
    Uso: <x-ui.button variant="primary">Salvar</x-ui.button>
--}}
@props([
    'variant' => 'primary', // primary | secondary | outline
    'type' => 'button',
])

@php
    $base = 'd-inline-flex items-center justify-center gap-1 px-3 py-2 rounded-md font-body font-medium text-base focus-visible-ring';
    $variants = [
        'primary'   => 'bg-action text-color-inverse bg-action-hover',
        'secondary' => 'bg-surface text-color-primary',
        'outline'   => 'border text-color-brand',
    ];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => $base . ' ' . ($variants[$variant] ?? $variants['primary'])]) }}
>
    {{ $slot }}
</button>
