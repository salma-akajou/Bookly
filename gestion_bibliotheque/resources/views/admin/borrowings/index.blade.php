<x-admin-layout>
    @section('title', 'Gestion des Emprunts')

    <div x-data="{
            search: '{{ request('search') }}',
            currentTab: '{{ request('tab', 'all') }}',
            loading: false,

            fetchBorrowings(url = null) {
                this.loading = true;
                const fetchUrl = url || `{{ route('admin.borrowings.index') }}?tab=${this.currentTab}&search=${this.search}`;
                fetch(fetchUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('borrowings-table-container').innerHTML = html;
                        lucide.createIcons();
                        this.bindPagination();
                    })
                    .finally(() => this.loading = false);
            },

            switchTab(tab) {
                this.currentTab = tab;
                this.fetchBorrowings();
            },

            bindPagination() {
                document.querySelectorAll('.admin-pagination a').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.fetchBorrowings(link.href);
                    });
                });
            }
         }"
         x-init="bindPagination()">

        <div class="space-y-8">

            <!-- Header -->
            <div data-aos="fade-down" style="position: relative; z-index: 50;" class="flex items-center justify-between gap-4 w-full">
                <!-- Search (Left side, takes max space) -->
                <div class="relative flex-1 group">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-bookly-olive transition-colors"></i>
                    <input type="text" x-model="search" @input.debounce.400ms="fetchBorrowings()"
                        placeholder="Rechercher par utilisateur ou livre..."
                        class="w-full pl-11 pr-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 placeholder-gray-400 text-sm transition-all font-medium">
                </div>

                <!-- Status Filter Dropdown & Loading Spinner (Right side) -->
                <div class="flex items-center gap-4 shrink-0">
                    <div x-show="loading" class="animate-spin text-bookly-olive">
                        <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                    </div>

                    <div class="relative inline-flex" x-data="{ 
                        open: false, 
                        tabLabels: {
                            all: 'Tous les statuts',
                            pending: 'Demandes en attente',
                            approved: 'Emprunts en cours',
                            overdue: 'Emprunts en retard',
                            returned: 'Livres retournés'
                        },
                        tabCounts: {
                            all: {{ $counts['all'] }},
                            pending: {{ $counts['pending'] }},
                            approved: {{ $counts['approved'] }},
                            overdue: {{ $counts['overdue'] }},
                            returned: {{ $counts['returned'] }}
                        }
                    }">
                        <button 
                            @click="open = !open"
                            @click.away="open = false"
                            type="button" 
                            class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-xl border-2 border-bookly-gray bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:border-bookly-olive/40 disabled:opacity-50 disabled:pointer-events-none min-w-[220px] justify-between transition-all"
                        >
                            <span x-text="tabLabels[currentTab]">Tous les statuts</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''"></i>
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
                            class="absolute right-0 top-full mt-2 w-56 min-w-[240px] bg-white shadow-xl rounded-xl p-2 border-2 border-bookly-gray"
                        >
                            <template x-for="(label, key) in tabLabels" :key="key">
                                <a class="flex items-center justify-between py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-bookly-gray focus:outline-none focus:bg-bookly-gray cursor-pointer transition-colors" 
                                   @click="switchTab(key); open = false">
                                    <span x-text="label"></span>
                                    <span :class="currentTab === key ? 'bg-bookly-olive text-white' : 'bg-gray-100 text-gray-500'" 
                                          class="px-2 py-0.5 rounded-full text-[10px] font-black transition-all"
                                          x-text="tabCounts[key]">
                                    </span>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div data-aos="fade-down" class="p-4 bg-emerald-50 border-2 border-emerald-100 rounded-2xl text-emerald-600 text-sm font-bold flex items-center">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-3"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div data-aos="fade-down" class="p-4 bg-rose-50 border-2 border-rose-100 rounded-2xl text-rose-500 text-sm font-bold flex items-center">
                    <i data-lucide="alert-triangle" class="w-5 h-5 mr-3"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Table -->
            <div data-aos="fade-up" data-aos-delay="100" id="borrowings-table-container"
                 class="bg-white rounded-[2rem] border-2 border-bookly-gray overflow-hidden shadow-sm">
                @include('admin.borrowings._table')
            </div>

        </div>
    </div>
</x-admin-layout>
