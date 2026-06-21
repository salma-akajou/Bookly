<x-admin-layout>
    @section('title', 'Gestion des Livres')

    <div x-data="{
            search: '{{ request('search') }}',
            category: '{{ request('category') }}',
            categoryLabel: 'Toutes les catégories',
            loading: false,

            openAddModal() {
                $store.bookModal.open('Ajouter un livre', '{{ route('admin.books.store') }}', 'POST');
            },

            openEditModal(book) {
                $store.bookModal.open('Modifier le livre', `/admin/books/${book.id}`, 'POST', book);
            },

            fetchBooks(url = null) {
                this.loading = true;
                const fetchUrl = url || `{{ route('admin.books.index') }}?search=${this.search}&category=${this.category}`;
                
                fetch(fetchUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    document.getElementById('books-table-container').innerHTML = html;
                    lucide.createIcons();
                    this.bindPagination();
                })
                .finally(() => this.loading = false);
            },
            bindPagination() {
                document.querySelectorAll('.admin-pagination a').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.fetchBooks(link.href);
                    });
                });
            }
         }"
         x-init="bindPagination()">

        <div class="space-y-8">
            <!-- Header Actions -->
            <div data-aos="fade-down" style="position: relative; z-index: 50;" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center space-x-4 flex-1">
                    <!-- Search -->
                    <div class="relative flex-1 max-w-md group">
                        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-bookly-olive transition-colors"></i>
                        <input type="text" x-model="search" @input.debounce.500ms="fetchBooks()" placeholder="Rechercher un livre ou auteur..." 
                            class="w-full pl-11 pr-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 placeholder-gray-400 text-sm transition-all font-medium">
                    </div>

                    <!-- Filter -->
                    <div class="relative inline-flex" x-data="{ open: false }">
                        <button 
                            @click="open = !open"
                            @click.away="open = false"
                            type="button" 
                            class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-xl border-2 border-bookly-gray bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:border-bookly-olive/40 disabled:opacity-50 disabled:pointer-events-none min-w-[200px] justify-between transition-all"
                        >
                            <span x-text="categoryLabel">Toutes les catégories</span>
                            <i data-lucide="chevron-down" class="size-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div 
                            x-show="open"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            style="z-index: 99999 !important;"
                            class="absolute left-0 top-full mt-2 w-56 min-w-60 bg-white shadow-xl rounded-xl p-2 border-2 border-bookly-gray"
                        >
                            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-bookly-gray focus:outline-none focus:bg-bookly-gray cursor-pointer transition-colors" 
                               @click="category = ''; categoryLabel = 'Toutes les catégories'; fetchBooks(); open = false">
                                Toutes les catégories
                            </a>
                            @foreach($categories as $cat)
                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-bookly-gray focus:outline-none focus:bg-bookly-gray cursor-pointer transition-colors" 
                                   @click="category = '{{ $cat->id }}'; categoryLabel = '{{ $cat->name }}'; fetchBooks(); open = false">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Loading Spinner -->
                    <div x-show="loading" class="animate-spin text-bookly-olive">
                        <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                    </div>
                </div>

                <button 
                    @click="openAddModal()" 
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-bookly-black text-white rounded-xl font-black text-xs hover:bg-gray-800 transition-all shadow-lg shadow-black/5 shrink-0"
                >
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                    Ajouter un livre
                </button>
            </div>

            @if(session('success'))
                <div data-aos="fade-down" class="p-4 bg-emerald-50 border-2 border-emerald-100 rounded-2xl text-emerald-600 text-sm font-bold flex items-center">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-3"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Books Table Container -->
            <div data-aos="fade-up" id="books-table-container" style="position: relative; z-index: 10;" class="bg-white rounded-[2rem] border-2 border-bookly-gray overflow-hidden shadow-sm relative">
                @include('admin.books._table')
            </div>
        </div>
    </div>
</x-admin-layout>
