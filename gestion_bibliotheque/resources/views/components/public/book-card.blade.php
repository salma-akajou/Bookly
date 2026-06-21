@props(['book'])

<div class="group flex flex-col h-full bg-transparent p-4 rounded-2xl hover:bg-white dark:hover:bg-slate-800 transition-all duration-300">
    <div class="relative aspect-[2/3] w-full rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-800 shadow-md group-hover:shadow-xl transition-shadow duration-300">
        @if($book->cover_image)
            <img class="w-full h-full object-cover" src="{{ Str::startsWith($book->cover_image, 'http') ? $book->cover_image : asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            </div>
        @endif
        
        <!-- Hover Action Overlay -->
        <div class="absolute inset-x-0 bottom-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-center gap-2 bg-gradient-to-t from-black/60 to-transparent">
             <a href="{{ route('books.show', $book) }}" class="inline-flex justify-center items-center w-10 h-10 text-sm font-semibold rounded-full border border-transparent bg-white text-gray-800 hover:bg-gray-100 shadow-sm dark:bg-slate-900 dark:text-white dark:hover:bg-slate-800">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            </a>
            <form action="#" method="POST"> <!-- Placeholder for Favoris action -->
                <button type="button" class="inline-flex justify-center items-center w-10 h-10 text-sm font-semibold rounded-full border border-transparent bg-white text-red-500 hover:bg-gray-100 shadow-sm dark:bg-slate-900 dark:hover:bg-slate-800">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                </button>
            </form>
        </div>
    </div>

    <div class="mt-4 text-center">
        <h3 class="text-lg font-bold text-gray-800 dark:text-white line-clamp-1 group-hover:text-primary-600 transition-colors">
            <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
        </h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 text-center">{{ $book->author }}</p>
    </div>
</div>
