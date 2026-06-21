<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-8 py-3 bg-bookly-black border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-widest hover:opacity-90 focus:bg-bookly-black active:bg-black focus:outline-none focus:ring-2 focus:ring-bookly-green focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
