@php
    $avatarStyles = [
        'A' => 'background-color: #F3E8FF; color: #7E22CE; border-color: #E9D5FF;',
        'B' => 'background-color: #DBEAFE; color: #1D4ED8; border-color: #BFDBFE;',
        'C' => 'background-color: #D1FAE5; color: #047857; border-color: #A7F3D0;',
        'D' => 'background-color: #FCE7F3; color: #BE185D; border-color: #FBCFE8;',
        'E' => 'background-color: #FEF3C7; color: #B45309; border-color: #FDE68A;',
        'F' => 'background-color: #CCFBF1; color: #0F766E; border-color: #99F6E4;',
        'G' => 'background-color: #E0E7FF; color: #4338CA; border-color: #C7D2FE;',
        'H' => 'background-color: #FFEDD5; color: #C2410C; border-color: #FED7AA;',
        'I' => 'background-color: #ECFEFF; color: #0E7490; border-color: #CFFAFE;',
        'J' => 'background-color: #FFE4E6; color: #BE123C; border-color: #FECDD3;',
        'K' => 'background-color: #F5F3FF; color: #6D28D9; border-color: #DDD6FE;',
        'L' => 'background-color: #E0F2FE; color: #0369A1; border-color: #BAE6FD;',
        'M' => 'background-color: #ECFDF5; color: #065F46; border-color: #D1FAE5;',
        'N' => 'background-color: #FDF4FF; color: #A21CAF; border-color: #F5D0FE;',
        'O' => 'background-color: #F3E8FF; color: #7E22CE; border-color: #E9D5FF;',
        'P' => 'background-color: #DBEAFE; color: #1D4ED8; border-color: #BFDBFE;',
        'Q' => 'background-color: #D1FAE5; color: #047857; border-color: #A7F3D0;',
        'R' => 'background-color: #FCE7F3; color: #BE185D; border-color: #FBCFE8;',
        'S' => 'background-color: #FEF3C7; color: #B45309; border-color: #FDE68A;',
        'T' => 'background-color: #CCFBF1; color: #0F766E; border-color: #99F6E4;',
        'U' => 'background-color: #E0E7FF; color: #4338CA; border-color: #C7D2FE;',
        'V' => 'background-color: #FFEDD5; color: #C2410C; border-color: #FED7AA;',
        'W' => 'background-color: #ECFEFF; color: #0E7490; border-color: #CFFAFE;',
        'X' => 'background-color: #FFE4E6; color: #BE123C; border-color: #FECDD3;',
        'Y' => 'background-color: #F5F3FF; color: #6D28D9; border-color: #DDD6FE;',
        'Z' => 'background-color: #E0F2FE; color: #0369A1; border-color: #BAE6FD;',
    ];
@endphp

@if($users->isEmpty())
    <div class="bg-white rounded-[2rem] border-2 border-bookly-gray p-20 text-center shadow-sm">
        <div class="flex flex-col items-center">
            <div class="w-16 h-16 rounded-full bg-bookly-gray flex items-center justify-center mb-4">
                <i data-lucide="users-round" class="w-8 h-8 text-gray-300"></i>
            </div>
            <p class="text-gray-400 font-bold text-base italic">Aucun lecteur inscrit trouvé</p>
        </div>
    </div>
@else
    <div class="bg-white rounded-[2rem] border-2 border-bookly-gray shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-black text-gray-600 border-b-2 border-bookly-gray bg-bookly-gray/10 uppercase tracking-wider">
                        <th class="px-4 py-4">Utilisateur</th>
                        <th class="px-4 py-4">Inscrit le</th>
                        <th class="px-4 py-4 text-center">Prêts actifs</th>
                        <th class="px-4 py-4 text-center">Prêts rendus</th>
                        <th class="px-4 py-4 text-center">Avis</th>
                        <th class="px-4 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-bookly-gray">
                    @foreach($users as $user)
                        @php
                            $initials = mb_strtoupper(mb_substr($user->name, 0, 1));
                            $avatarStyle = $avatarStyles[$initials] ?? 'background-color: #F1F5F9; color: #475569; border-color: #E2E8F0;';
                        @endphp
                        <tr class="hover:bg-bookly-gray/30 transition-colors group">
                            <!-- User Details -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full border flex items-center justify-center text-[13px] font-black shrink-0" style="{{ $avatarStyle }}">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-black text-bookly-black leading-tight">{{ $user->name }}</p>
                                        <p class="text-[11px] font-bold text-gray-400 mt-0.5">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Inscription Date -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-[12px] font-bold text-gray-600">{{ $user->created_at->format('d/m/Y') }}</span>
                            </td>

                            <!-- Active Borrowings -->
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                @if($user->active_borrowings_count > 0)
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-[10px] font-black border border-amber-200">
                                        {{ $user->active_borrowings_count }}
                                    </span>
                                @else
                                    <span class="text-[12px] font-bold text-gray-300">0</span>
                                @endif
                            </td>

                            <!-- Past Borrowings -->
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                <span class="text-[12px] font-bold {{ $user->past_borrowings_count > 0 ? 'text-gray-600' : 'text-gray-300' }}">
                                    {{ $user->past_borrowings_count }}
                                </span>
                            </td>

                            <!-- Written Comments -->
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                <span class="text-[12px] font-bold {{ $user->comments_count > 0 ? 'text-gray-600' : 'text-gray-300' }}">
                                    {{ $user->comments_count }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- History -->
                                    <button type="button" @click="openHistory({{ $user->id }}, '{{ addslashes($user->name) }}')" title="Voir l'historique"
                                        class="p-2 text-gray-400 hover:text-bookly-black hover:bg-bookly-gray rounded-lg transition-all border-2 border-transparent hover:border-bookly-gray">
                                        <i data-lucide="history" class="w-4 h-4"></i>
                                    </button>

                                    <!-- Delete -->
                                    @if($user->active_borrowings_count > 0)
                                        <button type="button" disabled title="Impossible de supprimer : cet utilisateur a des emprunts ou des demandes actives."
                                            class="p-2 text-gray-300 rounded-lg border-2 border-transparent cursor-not-allowed">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    @else
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Supprimer définitivement ce lecteur ? Cette action est irréversible.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Supprimer cet utilisateur"
                                                class="p-2 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition-all border-2 border-transparent hover:border-rose-200">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="p-6 border-t-2 border-bookly-gray bg-white admin-pagination">
                {{ $users->links('admin.partials.pagination') }}
            </div>
        @endif
    </div>
@endif
