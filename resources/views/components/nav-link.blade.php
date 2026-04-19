@props(['active' => false])

@php
$classes = ($active ?? false)
    ? 'px-3 py-2 rounded-lg text-sm font-medium text-white bg-gradient-to-r from-[#FF2D20]/20 to-[#FF6B2C]/20 border border-[#FF2D20]/30 transition-all duration-200'
    : 'px-3 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-800/50 transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>