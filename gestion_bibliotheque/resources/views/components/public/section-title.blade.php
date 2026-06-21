@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'mb-10']) }}>
    @if($subtitle)
        <p class="text-sm font-semibold text-primary-600 dark:text-primary-400 tracking-wide uppercase mb-2">{{ $subtitle }}</p>
    @endif
    <h2 class="text-3xl font-extrabold text-text-main dark:text-text-light sm:text-4xl relative inline-block">
        {{ $title }}
        <span class="absolute -bottom-2 left-0 w-1/3 h-1 bg-primary-500 rounded-full"></span>
    </h2>
</div>
