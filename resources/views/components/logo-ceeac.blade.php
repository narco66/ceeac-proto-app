@props([
    'size'    => 'md',      // sm | md | lg | xl
    'variant' => 'default', // default | light (fond sombre) | dark (fond clair)
    'text'    => false,     // afficher le nom complet sous le logo
    'class'   => '',
])

@php
    $sizes = [
        'sm'  => ['img' => 32,  'font' => '0.6rem'],
        'md'  => ['img' => 48,  'font' => '0.65rem'],
        'lg'  => ['img' => 72,  'font' => '0.75rem'],
        'xl'  => ['img' => 100, 'font' => '0.8rem'],
    ];
    $dim = $sizes[$size] ?? $sizes['md'];
@endphp

<div class="d-inline-flex flex-column align-items-center {{ $class }}">
    <img
        src="{{ asset('images/logo-ceeac.png') }}"
        alt="Logo officiel CEEAC-ECCAS"
        width="{{ $dim['img'] }}"
        height="{{ $dim['img'] }}"
        style="object-fit: contain; display: block;"
    >

    @if($text)
        <span style="
            font-size: {{ $dim['font'] }};
            font-weight: 600;
            letter-spacing: .03em;
            line-height: 1.25;
            text-align: center;
            margin-top: 6px;
            max-width: {{ $dim['img'] * 2.5 }}px;
            color: {{ $variant === 'light' ? 'rgba(255,255,255,.9)' : '#12263f' }};
        ">
            Commission de la<br>Communauté Économique des<br>États de l'Afrique Centrale
        </span>
    @endif
</div>
