@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-200 focus:border-bookly-green focus:ring-bookly-green rounded-xl shadow-sm py-3']) }}>
