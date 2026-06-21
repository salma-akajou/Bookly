@props(['active', 'icon'])

@php
$classes = ($active ?? false)
            ? 'flex items-center space-x-3 px-4 py-3 rounded-xl bg-white border-2 border-bookly-olive text-bookly-black shadow-sm transition-all duration-300 group'
            : 'flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-bookly-gray hover:text-bookly-black border-2 border-transparent transition-all duration-300 group';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    <div class="{{ ($active ?? false) ? 'text-bookly-olive' : 'text-gray-400 group-hover:text-bookly-olive' }} transition-colors">
        <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
    </div>
    <span class="font-black text-[13px] tracking-tight">{{ $slot }}</span>
</a>
