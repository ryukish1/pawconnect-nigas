@props([
    'href' => '#',
    'active' => false,
    'class' => ''
])

@php
    $baseClasses = 'inline-flex items-center px-4 py-2 text-sm font-medium transition-all duration-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2';
    
    $activeClasses = $active 
        ? 'bg-gold-100 text-gold-800 border border-gold-200 shadow-sm' 
        : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:ring-gray-500';
    
    $classes = $baseClasses . ' ' . $activeClasses . ' ' . $class;
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
