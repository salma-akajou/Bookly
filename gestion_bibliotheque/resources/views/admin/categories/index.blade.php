<x-admin-layout>
    @section('title', 'Gestion des Catégories')

    <div x-data="{
            search: '{{ request('search') }}',
            loading: false,

            /* ---- Modal State ---- */
            modalOpen: false,
            modalTitle: 'Ajouter une catégorie',
            modalAction: '{{ route('admin.categories.store') }}',
            modalMethod: 'POST',
            form: { id: null, name: '' },

            openAdd() {
                this.form = { id: null, name: '' };
                this.modalTitle = 'Ajouter une catégorie';
                this.modalAction = '{{ route('admin.categories.store') }}';
                this.modalMethod = 'POST';
                this.modalOpen = true;
            },

            openEdit(category) {
                this.form = { id: category.id, name: category.name };
                this.modalTitle = 'Modifier la catégorie';
                this.modalAction = `/admin/categories/${category.id}`;
                this.modalMethod = 'PUT';
                this.modalOpen = true;
            },

            fetchCategories(url = null) {
                this.loading = true;
                const fetchUrl = url || `{{ route('admin.categories.index') }}?search=${this.search}`;
                fetch(fetchUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('categories-table-container').innerHTML = html;
                        lucide.createIcons();
                        this.bindPagination();
                    })
                    .finally(() => this.loading = false);
            },

            bindPagination() {
                document.querySelectorAll('.admin-pagination a').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.fetchCategories(link.href);
                    });
                });
            }
         }"
         x-init="bindPagination()">

        <div class="space-y-8">

            <!-- Header Actions -->
            <div data-aos="fade-down" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center space-x-4 flex-1">
                    <!-- Search -->
                    <div class="relative flex-1 max-w-md group">
                        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-bookly-olive transition-colors"></i>
                        <input type="text" x-model="search" @input.debounce.400ms="fetchCategories()"
                            placeholder="Rechercher une catégorie..."
                            class="w-full pl-11 pr-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 placeholder-gray-400 text-sm transition-all font-medium">
                    </div>

                    <!-- Loading Spinner -->
                    <div x-show="loading" class="animate-spin text-bookly-olive">
                        <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                    </div>
                </div>

                <button @click="openAdd()"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-bookly-black text-white rounded-xl font-black text-xs hover:bg-gray-800 transition-all shadow-lg shadow-black/5 shrink-0">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                    Ajouter une catégorie
                </button>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div data-aos="fade-down" class="p-4 bg-emerald-50 border-2 border-emerald-100 rounded-2xl text-emerald-600 text-sm font-bold flex items-center">
                    <i data-lucide="check-circle" class="w-5 h-5 mr-3"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div data-aos="fade-down" class="p-4 bg-rose-50 border-2 border-rose-100 rounded-2xl text-rose-600 text-sm font-bold flex items-center">
                    <i data-lucide="alert-circle" class="w-5 h-5 mr-3"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Categories Table -->
            <div data-aos="fade-up" id="categories-table-container" class="bg-white rounded-[2rem] border-2 border-bookly-gray overflow-hidden shadow-sm relative">
                @include('admin.categories._table')
            </div>
        </div>

        <!-- ========== MODAL ========== -->
        <!-- Outer wrapper: x-show controls visibility, inner div handles centering -->
        <div x-show="modalOpen" x-cloak style="position: fixed; inset: 0; z-index: 9999;">

            <!-- Backdrop -->
            <div @click="modalOpen = false"
                 x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 style="position: absolute; inset: 0; background: rgba(15,23,42,0.6); backdrop-filter: blur(8px);"></div>

            <!-- Centering wrapper -->
            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; padding: 20px;">

                <!-- Modal Box -->
                <div x-show="modalOpen"
                     x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                     style="position: relative; width: 100%; max-width: 480px; background: #FFFFFF; border-radius: 28px; box-shadow: 0 40px 120px -20px rgba(0,0,0,0.5); border: 3px solid #F0F2F5; overflow: hidden;">

                <!-- Header -->
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 28px 36px; border-bottom: 2px solid #F0F2F5; background: #F8FAFC;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 44px; height: 44px; border-radius: 14px; background: rgba(181,201,154,0.2); display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="tags" style="width: 20px; height: 20px; color: #B5C99A;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 18px; font-weight: 900; color: #0F172A; margin: 0;" x-text="modalTitle"></h3>
                            <p style="font-size: 10px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin: 3px 0 0;">Bibliothèque Bookly</p>
                        </div>
                    </div>
                    <button @click="modalOpen = false" style="background: #FFFFFF; border: 2px solid #F0F2F5; border-radius: 14px; padding: 10px; cursor: pointer; color: #94A3B8;">
                        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>

                <!-- Form -->
                <form :action="modalAction" method="POST" style="padding: 32px 36px; background: #FFFFFF;">
                    @csrf
                    <input type="hidden" name="_method" :value="modalMethod">

                    <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 32px;">
                        <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em;">Nom de la catégorie</label>
                        <input type="text" name="name" x-model="form.name" required
                            placeholder="Ex : Science-Fiction, Histoire..."
                            style="width: 100%; border: 3px solid #F1F5F9; background: #F8FAFC; padding: 16px 20px; border-radius: 18px; font-size: 15px; font-weight: 700; color: #0F172A; outline: none; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#B5C99A'; this.style.background='#FFFFFF'"
                            onblur="this.style.borderColor='#F1F5F9'; this.style.background='#F8FAFC'">
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 16px; border-top: 2px solid #F1F5F9; padding-top: 24px;">
                        <button type="button" @click="modalOpen = false"
                            style="background: transparent; border: none; font-size: 11px; font-weight: 900; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.1em; cursor: pointer;">
                            Annuler
                        </button>
                        <button type="submit"
                            style="background: #0F172A; border: none; color: #FFFFFF; font-size: 11px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.12em; cursor: pointer; padding: 16px 32px; border-radius: 16px; box-shadow: 0 10px 30px -10px rgba(15,23,42,0.4);">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
            </div>
        </div>

    </div>
</x-admin-layout>
