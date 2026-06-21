<div class="overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[12px] font-black text-gray-600 border-b-2 border-bookly-gray bg-bookly-gray/10">
                <th class="px-8 py-5">#</th>
                <th class="px-8 py-5">Catégorie</th>
                <th class="px-8 py-5">Slug</th>
                <th class="px-8 py-5 text-center">Livres</th>
                <th class="px-8 py-5 text-center">Créée le</th>
                <th class="px-8 py-5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y-2 divide-bookly-gray">
            @forelse($categories as $category)
                <tr class="hover:bg-bookly-gray/30 transition-colors group">
                    <td class="px-8 py-5">
                        <span class="text-[12px] font-black text-gray-400">
                            {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                        </span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-bookly-olive/10 flex items-center justify-center shrink-0">
                                <i data-lucide="tag" class="w-4 h-4 text-bookly-olive"></i>
                            </div>
                            <span class="text-[15px] font-black text-bookly-black">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <code class="text-[11px] font-bold text-gray-500 bg-bookly-gray/50 px-2 py-1 rounded-lg">{{ $category->slug }}</code>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[11px] font-black
                            {{ $category->books_count > 0 ? 'bg-bookly-olive/10 text-bookly-olive' : 'bg-gray-100 text-gray-400' }}">
                            {{ $category->books_count }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <span class="text-[11px] font-bold text-gray-500">{{ $category->created_at->format('d/m/Y') }}</span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center justify-end space-x-2">
                            <!-- Edit -->
                            <button
                                @click="openEdit({ id: {{ $category->id }}, name: '{{ addslashes($category->name) }}' })"
                                class="p-2 text-gray-400 hover:text-bookly-olive hover:bg-bookly-olive/10 rounded-lg transition-all border-2 border-transparent hover:border-bookly-olive/20">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>

                            <!-- Delete (always allowed) -->
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                onsubmit="return confirm('Supprimer la catégorie « {{ addslashes($category->name) }} » ?')">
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
                                <i data-lucide="tags" class="w-8 h-8 text-gray-300"></i>
                            </div>
                            <p class="text-gray-400 font-bold text-base italic">Aucune catégorie trouvée</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($categories->hasPages())
    <div class="p-6 border-t-2 border-bookly-gray bg-white admin-pagination">
        {{ $categories->links('admin.partials.pagination') }}
    </div>
@endif
