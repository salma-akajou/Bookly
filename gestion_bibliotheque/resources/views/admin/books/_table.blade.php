<div class="overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[12px] font-black text-gray-600 border-b-2 border-bookly-gray bg-bookly-gray/10">
                <th class="px-8 py-5">Livre</th>
                <th class="px-8 py-5">Auteur</th>
                <th class="px-8 py-5">Catégorie</th>
                <th class="px-8 py-5 text-center">Copies</th>
                <th class="px-8 py-5 text-center">Disponible</th>
                <th class="px-8 py-5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y-2 divide-bookly-gray">
            @forelse($books as $book)
                <tr class="hover:bg-bookly-gray/30 transition-colors group">
                    <td class="px-8 py-5">
                        <div class="flex items-center space-x-4">
                            @php
                                $hasCover = false;
                                $coverUrl = '';
                                if ($book->cover_image) {
                                    if (filter_var($book->cover_image, FILTER_VALIDATE_URL) || str_starts_with($book->cover_image, 'http://') || str_starts_with($book->cover_image, 'https://')) {
                                        $hasCover = true;
                                        $coverUrl = $book->cover_image;
                                    } elseif (\Storage::disk('public')->exists($book->cover_image)) {
                                        $hasCover = true;
                                        $coverUrl = asset('storage/' . $book->cover_image);
                                    }
                                }
                            @endphp
                            @if($hasCover)
                                <img class="w-10 h-14 object-cover rounded shadow-sm border border-gray-200 flex-shrink-0" src="{{ $coverUrl }}" alt="{{ $book->title }}">
                            @else
                                <div class="w-10 h-14 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 rounded-lg shadow-sm border border-slate-200 flex items-center justify-center flex-shrink-0" title="{{ $book->title }}">
                                    <i data-lucide="book" class="w-5 h-5 opacity-60"></i>
                                </div>
                            @endif
                            <div>
                                <p class="text-[14px] font-black text-bookly-black line-clamp-1" title="{{ $book->title }}">{{ $book->title }}</p>
                                @if($book->published_year)
                                    <p class="text-[11px] font-bold text-gray-400 mt-0.5">{{ $book->published_year }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5 whitespace-nowrap">
                        <p class="text-[13px] font-bold text-gray-600">{{ $book->author }}</p>
                    </td>
                    <td class="px-8 py-5 whitespace-nowrap">
                        @if($book->category)
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black border uppercase whitespace-nowrap inline-block {{ $book->category->getBadgeColorClass() }}">
                                {{ $book->category->name }}
                            </span>
                        @else
                            <span class="text-gray-400 italic text-[11px]">Aucune</span>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-center whitespace-nowrap">
                        <span class="text-[14px] font-black text-bookly-black">{{ $book->total_copies }}</span>
                    </td>
                    <td class="px-8 py-5 text-center whitespace-nowrap">
                        <span @class([
                            'text-[14px] font-black px-3 py-1 rounded-lg',
                            'bg-bookly-olive/10 text-bookly-olive' => $book->available_copies > 0,
                            'bg-bookly-pink/10 text-bookly-pink' => $book->available_copies == 0,
                        ])>
                            {{ $book->available_copies }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <button 
                                @click="openEditModal({{ json_encode($book) }})"
                                class="p-2 text-gray-400 hover:text-bookly-olive hover:bg-bookly-olive/10 rounded-lg transition-all border-2 border-transparent hover:border-bookly-olive/20"
                            >
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition-all border-2 border-transparent hover:border-rose-200">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-full bg-bookly-gray flex items-center justify-center mb-4">
                                <i data-lucide="book-x" class="w-8 h-8 text-gray-300"></i>
                            </div>
                            <p class="text-gray-400 font-bold text-base italic">Aucun livre trouvé</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($books->hasPages())
    <div class="p-6 border-t-2 border-bookly-gray bg-white admin-pagination">
        {{ $books->links('admin.partials.pagination') }}
    </div>
@endif
