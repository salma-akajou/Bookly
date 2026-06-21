<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-50 overflow-x-hidden">
        <div class="fixed top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-bookly-pink rounded-full blur-3xl opacity-60 animate-blob-1"></div>
        <div class="fixed bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-bookly-olive rounded-full blur-3xl opacity-50 animate-blob-2"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center py-6 sm:py-0 relative z-10">
            <div class="mb-6">
                <a href="/">
                    <div class="text-3xl font-extrabold tracking-tighter text-bookly-black uppercase">
                        Bookly<span class="text-bookly-olive">.</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-8 bg-white shadow-sm overflow-hidden sm:rounded-[2rem] border-[3px] border-bookly-gray">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
