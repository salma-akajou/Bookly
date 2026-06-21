<x-admin-layout>
    @section('title', 'Tableau de bord')

    <div x-data="dashboardCharts({
        borrowingsHistory: {{ json_encode($charts['borrowings_history']) }},
        categoriesBreakdown: {{ json_encode($charts['categories_breakdown']) }},
        availability: {{ json_encode($charts['availability']) }}
    })" x-init="initCharts()" class="space-y-8">

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            <!-- Total Books -->
            <div class="bg-white p-6 rounded-[1.5rem] border-2 border-bookly-gray shadow-sm group hover:border-bookly-olive transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-lg bg-bookly-olive/10 flex items-center justify-center text-bookly-olive group-hover:bg-bookly-olive group-hover:text-white transition-all duration-300">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="flex flex-col" x-data="{ current: 0, target: {{ $stats['total_books'] }} }" x-init="let interval = setInterval(() => { if(current < target) { current += Math.ceil(target/20); if(current > target) current = target; } else { clearInterval(interval); } }, 30)">
                    <span class="text-[10px] font-black text-gray-600 mb-1 uppercase tracking-wider">Stock Total</span>
                    <h3 class="text-4xl font-black text-bookly-black tracking-tighter" x-text="current">0</h3>
                    <p class="text-[11px] font-black text-gray-700 mt-1">Livres enregistrés</p>
                </div>
            </div>

            <!-- Active Borrowings -->
            <div class="bg-white p-6 rounded-[1.5rem] border-2 border-bookly-gray shadow-sm group hover:border-bookly-black transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-lg bg-bookly-black/5 flex items-center justify-center text-bookly-black group-hover:bg-bookly-black group-hover:text-white transition-all duration-300">
                        <i data-lucide="repeat" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="flex flex-col" x-data="{ current: 0, target: {{ $stats['active_borrowings'] }} }" x-init="let interval = setInterval(() => { if(current < target) { current += Math.ceil(target/15); if(current > target) current = target; } else { clearInterval(interval); } }, 40)">
                    <span class="text-[10px] font-black text-gray-600 mb-1 uppercase tracking-wider">Flux Actuel</span>
                    <h3 class="text-4xl font-black text-bookly-black tracking-tighter" x-text="current">0</h3>
                    <p class="text-[11px] font-black text-gray-700 mt-1">Emprunts en cours</p>
                </div>
            </div>

            <!-- Overdue -->
            <div class="bg-white p-6 rounded-[1.5rem] border-2 border-bookly-gray shadow-sm group hover:border-bookly-pink transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-lg bg-bookly-pink/10 flex items-center justify-center text-bookly-pink group-hover:bg-bookly-pink group-hover:text-white transition-all duration-300">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="flex flex-col" x-data="{ current: 0, target: {{ $stats['overdue_borrowings'] }} }" x-init="let interval = setInterval(() => { if(current < target) { current++; if(current > target) current = target; } else { clearInterval(interval); } }, 50)">
                    <span class="text-[10px] font-black text-gray-600 mb-1 uppercase tracking-wider">Alertes</span>
                    <h3 class="text-4xl font-black text-bookly-black tracking-tighter" x-text="current">0</h3>
                    <p class="text-[11px] font-black text-gray-700 mt-1">Retards critiques</p>
                </div>
            </div>

            <!-- Total Users -->
            <div class="bg-white p-6 rounded-[1.5rem] border-2 border-bookly-gray shadow-sm group hover:border-bookly-olive transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-lg bg-bookly-olive/10 flex items-center justify-center text-bookly-olive group-hover:bg-bookly-olive group-hover:text-white transition-all duration-300">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>
                <div class="flex flex-col" x-data="{ current: 0, target: {{ $stats['total_users'] }} }" x-init="let interval = setInterval(() => { if(current < target) { current += Math.ceil(target/10); if(current > target) current = target; } else { clearInterval(interval); } }, 60)">
                    <span class="text-[10px] font-black text-gray-600 mb-1 uppercase tracking-wider">Membres</span>
                    <h3 class="text-4xl font-black text-bookly-black tracking-tighter" x-text="current">0</h3>
                    <p class="text-[11px] font-black text-gray-700 mt-1">Utilisateurs inscrits</p>
                </div>
            </div>
        </div>

        <!-- Charts Grid 1: Borrowing History (2/3) & Category Breakdown (1/3) -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Borrowing History (Left) -->
            <div class="xl:col-span-2 bg-white p-6 rounded-[2rem] border-2 border-bookly-gray shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-black text-bookly-black">Flux d'emprunts mensuel</h3>
                        <p class="text-[10px] font-bold text-gray-500">Volume de livres empruntés par mois</p>
                    </div>
                    <span class="text-[9px] font-black text-bookly-olive bg-bookly-olive/10 border border-bookly-olive/10 px-2 py-0.5 rounded-full uppercase tracking-wider">6 derniers mois</span>
                </div>
                <div id="borrowings-history-chart" class="w-full"></div>
            </div>

            <!-- Categories Distribution (Right) -->
            <div class="bg-white p-6 rounded-[2rem] border-2 border-bookly-gray shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-black text-bookly-black">Genres littéraires</h3>
                        <p class="text-[10px] font-bold text-gray-500">Répartition par catégories principales</p>
                    </div>
                    <i data-lucide="tags" class="w-4 h-4 text-gray-400"></i>
                </div>
                <div id="categories-distribution-chart" class="w-full flex items-center justify-center"></div>
            </div>
        </div>

        <!-- Charts Grid 2: Availability Radial (1/3) & Top Books (2/3) -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Availability Rate (Left) -->
            <div class="bg-white p-6 rounded-[2rem] border-2 border-bookly-gray shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-black text-bookly-black mb-1">Disponibilité du Stock</h3>
                    <p class="text-[10px] font-bold text-gray-500">Taux d'exemplaires en rayon</p>
                </div>
                <div id="availability-rate-chart" class="w-full my-4 flex items-center justify-center"></div>
                <div class="grid grid-cols-3 gap-2 text-center border-t-2 border-bookly-gray pt-4">
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Total</p>
                        <p class="text-sm font-black text-bookly-black" x-text="availability.total"></p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Dispo</p>
                        <p class="text-sm font-black text-bookly-olive" x-text="availability.available"></p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase">Sortis</p>
                        <p class="text-sm font-black text-rose-500" x-text="availability.borrowed"></p>
                    </div>
                </div>
            </div>

            <!-- Top Books (Right) -->
            <div class="xl:col-span-2 bg-white rounded-[2rem] border-2 border-bookly-gray overflow-hidden shadow-sm flex flex-col h-full">
                <div class="p-6 border-b-2 border-bookly-gray flex items-center justify-between bg-bookly-gray/5">
                    <div>
                        <h3 class="text-base font-black text-bookly-black">Livres les plus sollicités</h3>
                        <p class="text-[10px] font-bold text-gray-500">Palmarès des ouvrages les plus empruntés</p>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-bookly-olive/10 flex items-center justify-center text-bookly-olive">
                        <i data-lucide="award" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="divide-y-2 divide-bookly-gray overflow-y-auto flex-1 custom-scrollbar">
                    @forelse($charts['top_books'] as $book)
                        <div class="px-6 py-4 flex items-center justify-between hover:bg-bookly-gray/30 transition-colors">
                            <div class="flex items-center space-x-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-bookly-gray flex items-center justify-center shrink-0">
                                    <i data-lucide="book" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[13px] font-black text-bookly-black truncate">{{ $book->title }}</p>
                                    <p class="text-[10px] text-gray-500 font-bold truncate">{{ $book->author }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 shrink-0">
                                @if($book->category)
                                    <span class="hidden sm:inline-block px-2.5 py-0.5 rounded-full bg-bookly-olive/10 text-bookly-olive text-[9px] font-black border border-bookly-olive/15 uppercase">
                                        {{ $book->category->name }}
                                    </span>
                                @endif
                                <div class="text-right min-w-[50px]">
                                    <p class="text-xs font-black text-bookly-black">{{ $book->borrowings_count }}</p>
                                    <p class="text-[8px] text-gray-400 font-bold uppercase">Lecteurs</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center text-gray-500 font-black text-[11px] italic">
                            Aucune donnée de lecture disponible
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Overdue List & Recent Activity -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Overdue List -->
            <div class="xl:col-span-2 bg-white rounded-[2rem] border-2 border-bookly-gray overflow-hidden">
                <div class="p-6 border-b-2 border-bookly-gray">
                    <h3 class="text-lg font-black text-bookly-black">Retards de retour</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[11px] font-black text-gray-600 border-b-2 border-bookly-gray">
                                <th class="px-6 py-4">Utilisateur</th>
                                <th class="px-6 py-4">Livre</th>
                                <th class="px-6 py-4 text-right">Durée</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-bookly-gray">
                            @forelse($overdue_list as $borrowing)
                                <tr class="hover:bg-bookly-gray/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-lg bg-bookly-gray flex items-center justify-center text-[10px] font-black text-bookly-black mr-3">
                                                {{ substr($borrowing->user->name, 0, 1) }}
                                            </div>
                                            <p class="text-[13px] font-black text-bookly-black">{{ $borrowing->user->name }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-[13px] font-bold text-gray-700 line-clamp-1">{{ $borrowing->book->title }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="inline-flex px-3 py-1 rounded-full bg-bookly-pink/10 text-bookly-pink text-[11px] font-black border border-bookly-pink/20">
                                            {{ $borrowing->borrowed_at->diffForHumans(null, true) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-gray-600 font-black text-[10px] italic">
                                        Aucun retard ✨
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Activity Feed -->
            <div class="bg-white rounded-[2rem] border-2 border-bookly-gray p-6 flex flex-col h-full">
                <h3 class="text-lg font-black text-bookly-black mb-8">Activité</h3>
                <div class="space-y-6 flex-1 overflow-y-auto custom-scrollbar pr-2 max-h-[400px]">
                    @foreach($recent_borrowings as $activity)
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 mt-1">
                                @if($activity->status == 'approved')
                                    <div class="w-2 h-2 rounded-full bg-bookly-olive shadow-[0_0_8px_rgba(181,201,154,0.6)]"></div>
                                @elseif($activity->status == 'pending')
                                    <div class="w-2 h-2 rounded-full bg-bookly-pink shadow-[0_0_8px_rgba(255,229,236,0.6)]"></div>
                                @else
                                    <div class="w-2 h-2 rounded-full bg-gray-300"></div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-bookly-black leading-tight font-black">
                                    {{ $activity->user->name }}
                                    <span class="text-gray-600 font-bold">
                                        @if($activity->status == 'approved') emprunte @elseif($activity->status == 'pending') demande @else rend @endif
                                    </span>
                                </p>
                                <p class="text-[10px] text-gray-700 font-bold mt-0.5 italic line-clamp-1">"{{ $activity->book->title }}"</p>
                                <p class="text-[9px] font-black text-bookly-olive mt-1">
                                    {{ $activity->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
