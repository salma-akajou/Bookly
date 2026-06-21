<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-bookly-bg">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Bookly Admin') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <script src="https://unpkg.com/lucide@latest"></script>
        
        <!-- AOS Animations -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        
        <!-- ApexCharts -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans antialiased text-gray-900 overflow-hidden bg-white" x-data="{ sidebarOpen: false }">
        
        <div class="flex h-full overflow-hidden">
            <!-- Sidebar -->
            <aside 
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r-2 border-bookly-gray transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 lg:flex lg:flex-col shrink-0"
            >
                <div class="flex flex-col h-full tracking-tight">
                    <!-- Sidebar Header -->
                    <div class="p-8 flex items-center justify-between">
                        <div class="text-2xl font-black text-bookly-black">
                            Bookly<span class="text-bookly-olive">.</span>
                        </div>
                        <button @click="sidebarOpen = false" class="lg:hidden text-gray-500 hover:text-bookly-black p-2">
                             <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 px-6 space-y-3 overflow-y-auto custom-scrollbar">
                        <x-admin-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="layout-dashboard">
                            Tableau de bord
                        </x-admin-nav-link>

                        <x-admin-nav-link :href="route('admin.books.index')" :active="request()->routeIs('admin.books.*')" icon="book-open">
                            Livres
                        </x-admin-nav-link>

                        <x-admin-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" icon="tags">
                            Catégories
                        </x-admin-nav-link>

                        <x-admin-nav-link :href="route('admin.borrowings.index')" :active="request()->routeIs('admin.borrowings.*')" icon="repeat">
                            Emprunts
                        </x-admin-nav-link>

                        <x-admin-nav-link :href="route('admin.comments.index')" :active="request()->routeIs('admin.comments.*')" icon="message-square">
                            Commentaires
                        </x-admin-nav-link>

                        <x-admin-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users">
                            Utilisateurs
                        </x-admin-nav-link>
                    </nav>

                    <!-- Sidebar Footer -->
                    <div class="p-4 border-t-2 border-bookly-gray space-y-3">
                        <x-admin-nav-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')" icon="settings">
                            Paramètres
                        </x-admin-nav-link>

                        <div class="flex items-center p-3 rounded-xl bg-bookly-gray border-2 border-bookly-olive/5">
                            <div class="w-8 h-8 rounded-lg bg-bookly-olive flex items-center justify-center text-white font-black text-base shrink-0">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="ml-3 min-w-0">
                                <p class="text-[11px] font-black text-bookly-black truncate tracking-tight">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-bookly-olive font-bold mt-0.5">Admin</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                                @csrf
                                <button type="submit" class="p-2 text-gray-400 hover:text-rose-500 transition-colors">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Content Area -->
            <div class="flex-1 flex flex-col min-w-0" 
                x-data="{ 
                    notificationsOpen: false, 
                    notifications: [],
                    unreadCount: 0,
                    fetchNotifications() {
                        fetch('{{ route('admin.notifications.latest') }}')
                            .then(res => res.json())
                            .then(data => {
                                this.notifications = data;
                                // Simple logic: count alerts as unread for the demo
                                this.unreadCount = data.filter(n => n.type === 'alert').length;
                            });
                    }
                }"
                x-init="fetchNotifications()"
            >
                <!-- Top Header -->
                <header style="position: relative; z-index: 100;" class="h-20 bg-white border-b-2 border-bookly-gray flex items-center justify-between px-8 shrink-0">
                    <div class="flex items-center space-x-6">
                        <!-- Menu Toggle (Mobile) -->
                        <button @click="sidebarOpen = true" class="lg:hidden p-2 text-gray-500 hover:text-bookly-black">
                            <i data-lucide="menu" class="w-6 h-6"></i>
                        </button>
                        <h1 class="text-xl font-black text-bookly-black tracking-tight">
                            @yield('title', 'Admin')
                        </h1>
                    </div>

                    <div class="flex items-center space-x-8">
                        <!-- Notifications -->
                        <div class="relative">
                            <button 
                                @click="notificationsOpen = !notificationsOpen"
                                class="p-2.5 text-gray-500 hover:text-bookly-pink hover:bg-bookly-pink/5 rounded-xl border-2 border-transparent hover:border-bookly-pink/10 transition-all relative"
                            >
                                <i data-lucide="bell" class="w-6 h-6"></i>
                                <template x-if="unreadCount > 0">
                                    <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-bookly-pink border-2 border-white rounded-full"></span>
                                </template>
                            </button>

                            <!-- Dropdown -->
                            <div 
                                x-show="notificationsOpen" 
                                @click.away="notificationsOpen = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                class="absolute right-0 mt-3 w-80 bg-white border-2 border-bookly-gray rounded-2xl shadow-xl z-50 overflow-hidden"
                            >
                                <div class="p-4 border-b-2 border-bookly-gray bg-bookly-gray/30 flex items-center justify-between">
                                    <span class="text-[10px] font-black text-bookly-black tracking-widest">Notifications</span>
                                    <span class="px-2 py-0.5 rounded-full bg-bookly-pink/10 text-bookly-pink text-[9px] font-black" x-text="notifications.length + ' Nouvelles'"></span>
                                </div>
                                <div class="max-h-80 overflow-y-auto custom-scrollbar">
                                    <template x-for="n in notifications" :key="n.id">
                                        <div class="p-4 border-b border-bookly-gray hover:bg-bookly-gray/20 transition-colors flex items-start space-x-3">
                                            <div :class="n.type === 'alert' ? 'bg-bookly-pink' : 'bg-bookly-olive'" class="w-2 h-2 rounded-full mt-1.5 shrink-0"></div>
                                            <div>
                                                <p class="text-[10px] font-black text-bookly-black leading-tight" x-text="n.message"></p>
                                                <div class="flex items-center mt-1 space-x-2">
                                                    <span class="text-[9px] font-bold text-gray-500" x-text="n.user_name"></span>
                                                    <span class="text-[9px] font-black text-bookly-olive" x-text="n.time"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="notifications.length === 0">
                                        <div class="p-8 text-center text-gray-400 italic text-[10px] uppercase font-bold">
                                            Aucune notification
                                        </div>
                                    </template>
                                </div>
                                <a href="{{ route('admin.borrowings.index') }}" class="block p-3 text-center text-[9px] font-black text-gray-500 hover:text-bookly-black tracking-widest border-t border-bookly-gray hover:bg-bookly-gray/10">
                                    Voir tout l'historique
                                </a>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Body -->
                <main id="main-content" class="flex-1 overflow-y-auto overflow-x-hidden p-8 bg-white custom-scrollbar">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script>
            lucide.createIcons();
            
            document.addEventListener('alpine:init', () => {
                Alpine.store('bookModal', {
                    on: false,
                    title: 'Ajouter un livre',
                    action: '',
                    method: 'POST',
                    lookupLoading: false,
                    lookupError: '',
                    data: {
                        id: '',
                        title: '',
                        author: '',
                        category_id: '',
                        total_copies: '',
                        published_year: '',
                        description: '',
                        isbn: '',
                        cover_url: ''
                    },
                    open(title, action, method, data = null) {
                        this.title = title;
                        this.action = action;
                        this.method = method;
                        this.lookupError = '';
                        this.lookupLoading = false;
                        this.data = data ? { 
                            id: data.id || '',
                            title: data.title || '',
                            author: data.author || '',
                            category_id: data.category_id || '',
                            total_copies: data.total_copies || '',
                            published_year: data.published_year || '',
                            description: data.description || '',
                            isbn: '',
                            cover_url: ''
                        } : {
                            id: '', title: '', author: '', category_id: '', total_copies: '', published_year: '', description: '', isbn: '', cover_url: ''
                        };
                        this.on = true;
                        setTimeout(() => lucide.createIcons(), 50);
                    },
                    close() {
                        this.on = false;
                    },
                    lookupIsbn() {
                        const isbn = this.data.isbn ? this.data.isbn.trim() : '';
                        if (!isbn) {
                            this.lookupError = 'Veuillez saisir un ISBN.';
                            return;
                        }
                        this.lookupLoading = true;
                        this.lookupError = '';
                        this.data.cover_url = '';

                        fetch(`/admin/books/lookup/${isbn}`)
                            .then(res => {
                                if (!res.ok) {
                                    throw new Error('Aucun livre trouvé.');
                                }
                                return res.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    this.data.title = data.title || '';
                                    this.data.author = data.author || '';
                                    this.data.published_year = data.published_year || '';
                                    this.data.description = data.description || '';
                                    this.data.cover_url = data.cover_url || '';
                                    this.data.category_id = data.category_id || '';
                                } else {
                                    this.lookupError = 'Livre introuvable avec cet ISBN.';
                                }
                            })
                            .catch(err => {
                                this.lookupError = err.message || 'Livre introuvable.';
                            })
                            .finally(() => {
                                this.lookupLoading = false;
                                setTimeout(() => lucide.createIcons(), 50);
                            });
                    }
                });
            });

            // Re-run icons on any Alpine change or dynamic content if needed
            document.addEventListener('alpine:initialized', () => {
                lucide.createIcons();
            });
        </script>

        <!-- AOS JS -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                AOS.init({
                    duration: 1000,
                    easing: 'ease-out-quint',
                    once: true,
                    mirror: false,
                    container: '#main-content'
                });
            });
        </script>
        
        <style>
            [x-cloak] { display: none !important; }
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #D1D5DB; }
        </style>
        @stack('modals')
        
        <!-- Global Book Modal Component (Indestructible + Scrollable) -->
        <div x-data x-show="$store.bookModal.on" 
             style="position: fixed; inset: 0; z-index: 9999999; display: none;"
             x-cloak>
            
            <!-- 1. SOLID Backdrop -->
            <div x-show="$store.bookModal.on" 
                 x-transition:enter="transition duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 style="position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);"
                 @click="$store.bookModal.close()">
            </div>
            
            <!-- 2. SCROLLABLE Layer (Starts from top) -->
            <div style="position: fixed; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 40px 20px; overflow-y: auto;">
                
                <!-- 3. SOLID WHITE Modal Content (Compact & Elegant - Photo 1 Style) -->
                <div x-show="$store.bookModal.on"
                     x-transition:enter="transition duration-400"
                     x-transition:enter-start="opacity-0 translate-y-12"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition duration-300"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-12"                     style="position: relative; width: 100%; max-width: 460px; background-color: #FFFFFF !important; border-radius: 24px; box-shadow: 0 40px 100px -15px rgba(0,0,0,0.4); border: 3px solid #F0F2F5; flex-shrink: 0; margin-bottom: 40px; overflow: hidden; pointer-events: auto;">
                    
                    <!-- Header -->
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 24px; border-bottom: 3px solid #F0F2F5; background-color: #F8FAFC;">
                        <div style="display: flex; align-items: center;">
                            <div style="width: 38px; height: 38px; border-radius: 10px; background-color: rgba(181, 201, 154, 0.2); display: flex; align-items: center; justify-content: center; margin-right: 14px;">
                                <i data-lucide="book-open" style="width: 18px; height: 18px; color: #B5C99A;"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 16px; font-weight: 900; color: #0F172A; margin: 0; letter-spacing: -0.02em;" x-text="$store.bookModal.title"></h3>
                                <div style="display: flex; align-items: center; margin-top: 3px;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background-color: #B5C99A; margin-right: 6px;"></span>
                                    <p style="font-size: 9px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.05em;">ADMINISTRATION</p>
                                </div>
                            </div>
                        </div>
                        <button @click="$store.bookModal.close()" style="background: #FFFFFF; border: 2px solid #F0F2F5; border-radius: 12px; padding: 8px; cursor: pointer; color: #94A3B8;">
                            <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                    
                    <!-- Form -->
                    <form :action="$store.bookModal.action" method="POST" enctype="multipart/form-data" style="padding: 20px 24px; background-color: #FFFFFF;">
                        @csrf
                        <template x-if="$store.bookModal.data.id">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div style="display: flex; flex-direction: column; gap: 16px;">
                            <!-- ISBN Lookup Field (Visible only when adding a book) -->
                            <template x-if="!$store.bookModal.data.id">
                                <div style="display: flex; flex-direction: column; gap: 8px; background-color: #F8FAFC; border: 2.5px dashed #E2E8F0; padding: 16px; border-radius: 16px;">
                                    <label style="font-size: 10px; font-weight: 900; color: #475569; text-transform: uppercase; letter-spacing: 0.12em; padding-left: 4px;">Recherche rapide par ISBN</label>
                                    <div style="display: flex; gap: 10px; position: relative;">
                                        <input type="text" placeholder="Ex: 9782070415793" x-model="$store.bookModal.data.isbn" @keydown.enter.prevent="$store.bookModal.lookupIsbn()"
                                            style="flex: 1; border: 2.5px solid #F1F5F9; background-color: #FFFFFF; padding: 10px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; color: #0F172A; outline: none; transition: border-color 0.2s;"
                                            onfocus="this.style.borderColor='#B5C99A';"
                                            onblur="this.style.borderColor='#F1F5F9';">
                                        <button type="button" @click="$store.bookModal.lookupIsbn()" :disabled="$store.bookModal.lookupLoading"
                                            style="background: #0F172A; border: none; color: #FFFFFF; font-size: 11px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; cursor: pointer; padding: 10px 18px; border-radius: 12px; display: flex; align-items: center; gap: 6px; min-width: 120px; justify-content: center; transition: opacity 0.2s;">
                                            <template x-if="!$store.bookModal.lookupLoading">
                                                <span style="display: flex; align-items: center; gap: 6px;">
                                                    <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                                                    <span>Rechercher</span>
                                                </span>
                                            </template>
                                            <template x-if="$store.bookModal.lookupLoading">
                                                <span style="display: flex; align-items: center; gap: 6px;">
                                                    <svg class="animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="width: 14px; height: 14px; color: #FFFFFF;">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    <span>Recherche...</span>
                                                </span>
                                            </template>
                                        </button>
                                    </div>
                                    <template x-if="$store.bookModal.lookupError">
                                        <p style="font-size: 11px; font-weight: 700; color: #EF4444; margin: 4px 0 0 0; padding-left: 4px;" x-text="$store.bookModal.lookupError"></p>
                                    </template>
                                </div>
                            </template>

                            <!-- Cover Preview (Fetched from API) -->
                            <template x-if="$store.bookModal.data.cover_url">
                                <div style="display: flex; align-items: center; gap: 16px; background-color: rgba(181, 201, 154, 0.1); border: 2px solid rgba(181, 201, 154, 0.2); padding: 12px; border-radius: 16px;">
                                    <img :src="$store.bookModal.data.cover_url" style="width: 50px; height: 70px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border: 1px solid #E2E8F0;" alt="Couverture trouvée">
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        <span style="font-size: 11px; font-weight: 900; color: #B5C99A; text-transform: uppercase; letter-spacing: 0.05em;">Couverture détectée</span>
                                        <p style="font-size: 11px; font-weight: 700; color: #64748B; margin: 0; line-height: 1.3;">L'image sera téléchargée automatiquement lors de l'enregistrement.</p>
                                        <!-- Hidden input to submit the cover_url -->
                                        <input type="hidden" name="cover_url" :value="$store.bookModal.data.cover_url">
                                    </div>
                                </div>
                            </template>
                            <!-- Titre -->
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em; padding-left: 4px;">Titre du livre</label>
                                <input type="text" name="title" x-model="$store.bookModal.data.title" required 
                                    style="width: 100%; border: 2.5px solid #F1F5F9; background-color: #F8FAFC; padding: 10px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; color: #0F172A; outline: none; transition: all 0.3s;"
                                    onfocus="this.style.borderColor='#B5C99A'; this.style.backgroundColor='#FFFFFF'"
                                    onblur="this.style.borderColor='#F1F5F9'; this.style.backgroundColor='#F8FAFC'">
                            </div>

                            <!-- Auteur -->
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em; padding-left: 4px;">Auteur</label>
                                <input type="text" name="author" x-model="$store.bookModal.data.author" required 
                                    style="width: 100%; border: 2.5px solid #F1F5F9; background-color: #F8FAFC; padding: 10px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; color: #0F172A; outline: none;"
                                    onfocus="this.style.borderColor='#B5C99A'; this.style.backgroundColor='#FFFFFF'"
                                    onblur="this.style.borderColor='#F1F5F9'; this.style.backgroundColor='#F8FAFC'">
                            </div>

                            <!-- Image de Couverture (Matched Design) -->
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em; padding-left: 4px;">Illustration de couverture</label>
                                <div style="position: relative; width: 100%; border: 2.5px solid #F1F5F9; background-color: #F8FAFC; border-radius: 12px; overflow: hidden; transition: all 0.3s;"
                                     onmouseenter="this.style.borderColor='#B5C99A'; this.style.backgroundColor='#FFFFFF'"
                                     onmouseleave="this.style.borderColor='#F1F5F9'; this.style.backgroundColor='#F8FAFC'">
                                    <input type="file" name="cover_image" 
                                        style="position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; z-index: 10;"
                                        onchange="this.nextElementSibling.querySelector('span').innerText = this.files[0].name">
                                    <div style="padding: 10px 14px; display: flex; align-items: center; gap: 10px; pointer-events: none;">
                                        <i data-lucide="image-plus" style="width: 18px; height: 18px; color: #94A3B8;"></i>
                                        <span style="font-size: 13px; font-weight: 700; color: #94A3B8;">Choisir une image...</span>
                                    </div>
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                <div style="display: flex; flex-direction: column; gap: 8px;"
                                     x-data="{ 
                                         openCategory: false, 
                                         categories: [
                                             @foreach(\App\Models\Category::all() as $cat)
                                                 { id: '{{ $cat->id }}', name: '{{ addslashes($cat->name) }}' },
                                             @endforeach
                                         ],
                                         getSelectedName() {
                                             const cat = this.categories.find(c => c.id == $store.bookModal.data.category_id);
                                             return cat ? cat.name : 'Choisir...';
                                         }
                                     }">
                                    <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em;">Catégorie</label>
                                    
                                    <input type="hidden" name="category_id" :value="$store.bookModal.data.category_id">
                                    
                                    <div style="position: relative;">
                                        <button 
                                            @click="openCategory = !openCategory"
                                            @click.away="openCategory = false"
                                            type="button" 
                                            style="width: 100%; border: 2.5px solid #F1F5F9; background-color: #F8FAFC; padding: 10px 14px; border-radius: 12px; font-size: 13px; font-weight: 700; color: #0F172A; outline: none; display: flex; align-items: center; justify-content: space-between; cursor: pointer; text-align: left;"
                                        >
                                            <span x-text="getSelectedName()">Choisir...</span>
                                            <i data-lucide="chevron-down" style="width: 14px; height: 14px; color: #94A3B8; transition: transform 0.2s;" :style="openCategory ? 'transform: rotate(180deg);' : ''"></i>
                                        </button>

                                        <div 
                                            x-show="openCategory"
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 scale-95"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-75"
                                            x-transition:leave-start="opacity-100 scale-100"
                                            x-transition:leave-end="opacity-0 scale-95"
                                            style="position: absolute; left: 0; right: 0; top: 100%; margin-top: 4px; background-color: #FFFFFF; border: 2.5px solid #F1F5F9; border-radius: 12px; box-shadow: 0 15px 30px -10px rgba(0,0,0,0.1); z-index: 99999999; max-height: 180px; overflow-y: auto; padding: 6px;"
                                            class="custom-scrollbar"
                                        >
                                            <template x-for="cat in categories" :key="cat.id">
                                                <a 
                                                    @click="$store.bookModal.data.category_id = cat.id; openCategory = false"
                                                    style="display: flex; align-items: center; padding: 10px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; color: #0F172A; cursor: pointer; transition: all 0.2s;"
                                                    class="hover:bg-bookly-gray"
                                                >
                                                    <span x-text="cat.name"></span>
                                                </a>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em;">Année</label>
                                    <input type="number" name="published_year" x-model="$store.bookModal.data.published_year" 
                                        style="width: 100%; border: 2.5px solid #F1F5F9; background-color: #F8FAFC; padding: 10px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; color: #0F172A; outline: none;">
                                </div>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em; padding-left: 4px;">Stock (Copies)</label>
                                <input type="number" name="total_copies" x-model="$store.bookModal.data.total_copies" required min="1" 
                                    style="width: 100%; border: 2.5px solid #F1F5F9; background-color: #F8FAFC; padding: 10px 14px; border-radius: 12px; font-size: 14px; font-weight: 900; color: #0F172A;">
                            </div>

                            <!-- Description -->
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <label style="font-size: 10px; font-weight: 900; color: #64748B; text-transform: uppercase; letter-spacing: 0.12em; padding-left: 4px;">Description</label>
                                <textarea name="description" x-model="$store.bookModal.data.description" rows="3" 
                                    style="width: 100%; border: 2.5px solid #F1F5F9; background-color: #F8FAFC; padding: 10px 14px; border-radius: 12px; font-size: 13px; font-weight: 500; color: #0F172A; outline: none; line-height: 1.5;"
                                    placeholder="Résumé de l'ouvrage..."></textarea>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 24px; border-top: 2.5px solid #F1F5F9; padding-top: 18px;">
                            <button type="button" @click="$store.bookModal.close()" style="background: transparent; border: none; font-size: 11px; font-weight: 900; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.1em; cursor: pointer;">
                                Annuler
                            </button>
                            <button type="submit" style="background: #0F172A; border: none; color: #FFFFFF; font-size: 11px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.15em; cursor: pointer; padding: 10px 20px; border-radius: 12px; box-shadow: 0 10px 20px -8px rgba(15, 23, 42, 0.4);">
                                Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </body>
</html>
