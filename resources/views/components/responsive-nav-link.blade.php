@props(['active' => false])

@php
$classes = ($active ?? false)
    ? 'block w-full px-4 py-2 text-left text-sm font-medium text-white bg-gradient-to-r from-[#FF2D20]/20 to-[#FF6B2C]/20 border-l-4 border-[#FF2D20] transition-all duration-200'
    : 'block w-full px-4 py-2 text-left text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-800/50 transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>