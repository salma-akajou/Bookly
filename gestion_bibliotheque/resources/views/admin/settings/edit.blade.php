<x-admin-layout>
    @section('title', 'Paramètres de la Bibliothèque')

    <div class="w-full">
        
        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border-2 border-emerald-100 rounded-2xl text-emerald-600 text-sm font-bold flex items-center shadow-sm">
                <i data-lucide="check-circle" class="w-5 h-5 mr-3"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-rose-50 border-2 border-rose-100 rounded-2xl text-rose-500 text-sm font-bold flex items-center shadow-sm">
                <i data-lucide="alert-triangle" class="w-5 h-5 mr-3"></i>
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Section 1: General Settings -->
            <div class="bg-white border-2 border-bookly-gray rounded-[2rem] p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-bookly-gray flex items-center justify-center text-gray-500">
                        <i data-lucide="sliders" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-bookly-black">Configuration Générale</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">Identité de l'établissement</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Library Name -->
                    <div class="flex flex-col gap-2">
                        <label for="library_name" class="text-[10px] font-black text-gray-400 uppercase tracking-wider pl-1">Nom de la bibliothèque</label>
                        <input type="text" name="library_name" id="library_name" value="{{ old('library_name', $settings['library_name'] ?? '') }}" required
                            class="w-full px-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 text-sm font-bold text-bookly-black transition-all">
                        @error('library_name')
                            <p class="text-rose-500 text-[11px] font-bold pl-1 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact Email -->
                    <div class="flex flex-col gap-2">
                        <label for="contact_email" class="text-[10px] font-black text-gray-400 uppercase tracking-wider pl-1">Adresse e-mail de contact</label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required
                            class="w-full px-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 text-sm font-bold text-bookly-black transition-all">
                        @error('contact_email')
                            <p class="text-rose-500 text-[11px] font-bold pl-1 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Loan Policies -->
            <div class="bg-white border-2 border-bookly-gray rounded-[2rem] p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-bookly-gray flex items-center justify-center text-gray-500">
                        <i data-lucide="scale" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-bookly-black">Règles & Conditions de Prêt</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">Paramétrage des restrictions d'emprunt</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Max Borrow Duration -->
                    <div class="flex flex-col gap-2">
                        <label for="max_borrow_days" class="text-[10px] font-black text-gray-400 uppercase tracking-wider pl-1">Durée maximale d'un emprunt (jours)</label>
                        <input type="number" name="max_borrow_days" id="max_borrow_days" value="{{ old('max_borrow_days', $settings['max_borrow_days'] ?? '') }}" required min="1" max="365"
                            class="w-full px-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 text-sm font-black text-bookly-black transition-all">
                        @error('max_borrow_days')
                            <p class="text-rose-500 text-[11px] font-bold pl-1 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Borrow Books count -->
                    <div class="flex flex-col gap-2">
                        <label for="max_borrow_books" class="text-[10px] font-black text-gray-400 uppercase tracking-wider pl-1">Livres max empruntables à la fois</label>
                        <input type="number" name="max_borrow_books" id="max_borrow_books" value="{{ old('max_borrow_books', $settings['max_borrow_books'] ?? '') }}" required min="1" max="50"
                            class="w-full px-4 py-2.5 bg-white border-2 border-bookly-gray rounded-xl focus:ring-0 focus:border-bookly-olive/40 text-sm font-black text-bookly-black transition-all">
                        @error('max_borrow_books')
                            <p class="text-rose-500 text-[11px] font-bold pl-1 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit buttons footer -->
            <div class="flex justify-end gap-4">
                <button type="reset" class="px-5 py-2.5 bg-transparent text-gray-400 font-black text-[11px] uppercase tracking-widest hover:text-bookly-black transition-colors">
                    Réinitialiser
                </button>
                <button type="submit" class="px-6 py-3 bg-bookly-black text-white font-black text-[11px] uppercase tracking-widest rounded-xl hover:bg-bookly-black/90 transition-all shadow-md">
                    Enregistrer les modifications
                </button>
            </div>

        </form>
    </div>
</x-admin-layout>
