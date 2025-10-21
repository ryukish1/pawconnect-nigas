@props([
    'variant' => 'primary',
    'size' => 'medium',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'class' => ''
])

@php
    $baseClasses = 'btn';
    
    // Size variants
    $sizeClasses = [
        'small' => 'btn-sm',
        'medium' => 'btn-md',
        'large' => 'btn-lg'
    ];
    
    // Color variants
    $variantClasses = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'outline' => 'btn-outline',
        'ghost' => 'btn-ghost',
        'danger' => 'btn-danger',
        'success' => 'btn-success'
    ];
    
    $classes = $baseClasses . ' ' . $sizeClasses[$size] . ' ' . $variantClasses[$variant] . ' ' . $class;
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} @disabled($disabled)>
        {{ $slot }}
    </button>
@endif
