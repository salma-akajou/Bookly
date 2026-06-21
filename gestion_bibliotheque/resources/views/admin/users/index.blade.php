<x-admin-layout>
    @section('title', 'Gestion des Utilisateurs')

    <div x-data="{
            search: '{{ request('search') }}',
            loading: false,
            historyOpen: false,
            loadingHistory: false,
            historyHtml: '',
            currentUser: '',

            fetchUsers(url = null) {
                this.loading = true;
                const fetchUrl = url || `{{ route('admin.users.index') }}?search=${this.search}`;
                fetch(fetchUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('users-list-container').innerHTML = html;
                        lucide.createIcons();
                        this.bindPagination();
                    })
                    .finally(() => this.loading = false);
            },

            openHistory(userId, userName) {
                this.currentUser = userName;
                this.historyOpen = true;
                this.loadingHistory = true;
                this.historyHtml = '';
                
                fetch(`/admin/users/${userId}/borrowings`)
                    .then(res => res.text())
                    .then(html => {
                        this.historyHtml = html;
                    })
                    .finally(() => {
                        this.loadingHistory = false;
                        setTimeout(() => lucide.createIcons(), 50);
                    });
            },

            closeHistory() {
                this.historyOpen = false;
                this.historyHtml = '';
            },

            bindPagination() {
                document.querySelectorAll('.admin-pagination a').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.fetchUsers(link.href);
                    });
                });
            }
         }"
         x-init="bindPagination()">

        <div class="space-y-8">
            <!-- Header Filter Actions -->
            <div style="position: relative; z-index: 50;" class="flex items-center justify-between gap-4 w-full">
                <!-- Search bar -->
                <div class="relative flex-1 group">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-bookly-olive transition-colors"></i>
                    <input type="text" x-model="search" @input.debounce.400ms="fetchUsers()"
                        placeholder="Rechercher un lecteur par nom ou adresse e-mail..."
                        class="w-full pl-11 pr-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 placeholder-gray-400 text-sm transition-all font-medium">
                </div>

                <div x-show="loading" class="animate-spin text-bookly-olive shrink-0" style="display: none;">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- Flash Session Alerts -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-2 border-emerald-100 rounded-2xl text-emerald-600 text-sm font-bold flex items-center">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-3"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border-2 border-rose-100 rounded-2xl text-rose-500 text-sm font-bold flex items-center">
                    <i data-lucide="alert-triangle" class="w-5 h-5 mr-3"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Users List Container -->
            <div id="users-list-container" class="relative min-h-[300px]">
                @include('admin.users._list')
            </div>

        </div>

        <!-- Dynamic User Borrowings Modal (Premium Styling matching book details) -->
        <div x-show="historyOpen" 
             style="position: fixed; inset: 0; z-index: 99999; display: none;"
             x-cloak>
            
            <!-- Backdrop -->
            <div x-show="historyOpen" 
                 x-transition:enter="transition duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 style="position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);"
                 @click="closeHistory()">
            </div>
            
            <!-- Modal Body Container -->
            <div style="position: fixed; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px; overflow-y: auto;">
                
                <!-- Card Container -->
                <div x-show="historyOpen"
                     x-transition:enter="transition duration-300 ease-out"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition duration-200 ease-in"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                     style="position: relative; width: 100%; max-width: 600px; background-color: #FFFFFF; border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); border: 3px solid #F0F2F5; overflow: hidden;">
                    
                    <!-- Header -->
                    <div class="px-6 py-4 border-b-3 border-bookly-gray bg-bookly-gray/20 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-bookly-olive/20 flex items-center justify-center text-bookly-olive">
                                <i data-lucide="history" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-bookly-black" x-text="'Historique de ' + currentUser"></h3>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">Lecteur de la bibliothèque</p>
                            </div>
                        </div>
                        <button @click="closeHistory()" class="bg-white border-2 border-bookly-gray rounded-lg p-2 text-gray-400 hover:text-bookly-black transition-colors">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Content -->
                    <div class="p-6 max-h-[400px] overflow-y-auto custom-scrollbar bg-white">
                        <template x-if="loadingHistory">
                            <div class="flex flex-col items-center justify-center py-12 gap-3">
                                <div class="animate-spin text-bookly-olive">
                                    <i data-lucide="refresh-cw" class="w-8 h-8"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Chargement de l'historique...</p>
                            </div>
                        </template>

                        <div x-show="!loadingHistory" x-html="historyHtml"></div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="px-6 py-4 border-t-2 border-bookly-gray bg-bookly-gray/10 flex justify-end">
                        <button @click="closeHistory()" class="px-4 py-2 bg-bookly-black text-white font-black text-[10px] uppercase tracking-wider rounded-xl hover:bg-bookly-black/90 transition-colors shadow-sm">
                            Fermer
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>
</x-admin-layout>
