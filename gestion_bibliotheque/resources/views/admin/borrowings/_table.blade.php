<div class="overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[12px] font-black text-gray-600 border-b-2 border-bookly-gray bg-bookly-gray/10">
                <th class="px-8 py-5">Utilisateur</th>
                <th class="px-8 py-5">Livre</th>
                <th class="px-8 py-5 text-center">Statut</th>
                <th class="px-8 py-5 text-center">Emprunté le</th>
                <th class="px-8 py-5 text-center">Retourné le</th>
                <th class="px-8 py-5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y-2 divide-bookly-gray">
            @forelse($borrowings as $borrowing)
                @php
                    $isOverdue = false;
                    $daysOverdue = 0;
                    $daysLeft = 0;
                    if ($borrowing->status === 'approved' && $borrowing->borrowed_at) {
                        $dueDate = $borrowing->borrowed_at->copy()->addDays(14);
                        if ($dueDate->isPast()) {
                            $isOverdue = true;
                            $daysOverdue = (int) now()->diffInDays($dueDate);
                        } else {
                            $daysLeft = (int) now()->diffInDays($dueDate);
                        }
                    }
                    
                    // Avatar Initials & Color styling
                    $initials = mb_strtoupper(mb_substr($borrowing->user->name, 0, 1));
                    $avatarColors = [
                        'A' => 'bg-purple-100 text-purple-700 border-purple-200',
                        'B' => 'bg-blue-100 text-blue-700 border-blue-200',
                        'C' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'D' => 'bg-pink-100 text-pink-700 border-pink-200',
                        'E' => 'bg-amber-100 text-amber-700 border-amber-200',
                        'F' => 'bg-teal-100 text-teal-700 border-teal-200',
                        'G' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                        'H' => 'bg-orange-100 text-orange-700 border-orange-200',
                        'I' => 'bg-cyan-100 text-cyan-700 border-cyan-200',
                        'J' => 'bg-rose-100 text-rose-700 border-rose-200',
                        'K' => 'bg-violet-100 text-violet-700 border-violet-200',
                        'L' => 'bg-sky-100 text-sky-700 border-sky-200',
                        'M' => 'bg-lime-100 text-lime-700 border-lime-200',
                        'N' => 'bg-fuchsia-100 text-fuchsia-700 border-fuchsia-200',
                        'O' => 'bg-purple-100 text-purple-700 border-purple-200',
                        'P' => 'bg-blue-100 text-blue-700 border-blue-200',
                        'Q' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'R' => 'bg-pink-100 text-pink-700 border-pink-200',
                        'S' => 'bg-amber-100 text-amber-700 border-amber-200',
                        'T' => 'bg-teal-100 text-teal-700 border-teal-200',
                        'U' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                        'V' => 'bg-orange-100 text-orange-700 border-orange-200',
                        'W' => 'bg-cyan-100 text-cyan-700 border-cyan-200',
                        'X' => 'bg-rose-100 text-rose-700 border-rose-200',
                        'Y' => 'bg-violet-100 text-violet-700 border-violet-200',
                        'Z' => 'bg-sky-100 text-sky-700 border-sky-200',
                    ];
                    $avatarClass = $avatarColors[$initials] ?? 'bg-slate-100 text-slate-700 border-slate-200';

                    // Book Cover check
                    $hasCover = false;
                    $coverUrl = '';
                    $book = $borrowing->book;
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
                <tr class="transition-colors group hover:bg-bookly-gray/20">
                    <!-- User -->
                    <td class="px-8 py-5 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full border flex items-center justify-center text-[13px] font-black shrink-0 {{ $avatarClass }}">
                                {{ $initials }}
                            </div>
                            <div>
                                <p class="text-[13px] font-black text-bookly-black leading-tight">{{ $borrowing->user->name }}</p>
                                <p class="text-[11px] font-bold text-gray-400 mt-0.5">{{ $borrowing->user->email }}</p>
                            </div>
                        </div>
                    </td>

                    <!-- Book -->
                    <td class="px-8 py-5">
                        <div class="flex items-center space-x-3">
                            @if($hasCover)
                                <img class="w-8 h-11 object-cover rounded shadow-sm border border-gray-150 flex-shrink-0" src="{{ $coverUrl }}" alt="{{ $book->title }}">
                            @else
                                <div class="w-8 h-11 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 rounded shadow-sm border border-slate-200 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="book" class="w-4 h-4 opacity-60"></i>
                                </div>
                            @endif
                            <div class="max-w-[320px]">
                                <p class="text-[13px] font-black text-bookly-black line-clamp-1" title="{{ $book->title }}">{{ $book->title }}</p>
                                <p class="text-[11px] font-bold text-gray-400 mt-0.5 leading-none">{{ $book->author }}</p>
                            </div>
                        </div>
                    </td>

                    <!-- Status -->
                    <td class="px-8 py-5 text-center whitespace-nowrap">
                        @if($isOverdue)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-100 text-rose-600 text-[10px] font-black border border-rose-200 animate-pulse">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                En retard ({{ $daysOverdue }}j)
                            </span>
                        @elseif($borrowing->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 text-amber-600 text-[10px] font-black border border-amber-200">
                                <i data-lucide="hourglass" class="w-3.5 h-3.5"></i>
                                En attente
                            </span>
                        @elseif($borrowing->status === 'approved')
                            @if($daysLeft <= 3)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-orange-50 text-orange-600 text-[10px] font-black border border-orange-200">
                                    <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                                    Urgent ({{ $daysLeft }}j restants)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black border border-emerald-200">
                                    <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                                    En cours ({{ $daysLeft }}j)
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-black border border-emerald-200">
                                <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                                Retourné
                            </span>
                        @endif
                    </td>

                    <!-- Borrowed at -->
                    <td class="px-8 py-5 text-center whitespace-nowrap">
                        @if($borrowing->borrowed_at)
                            <span class="text-[12px] font-bold text-gray-600">{{ $borrowing->borrowed_at->format('d/m/Y') }}</span>
                        @else
                            <span class="text-gray-300 text-[12px] font-bold">—</span>
                        @endif
                    </td>

                    <!-- Returned at -->
                    <td class="px-8 py-5 text-center whitespace-nowrap">
                        @if($borrowing->returned_at)
                            <span class="text-[12px] font-bold text-gray-600">{{ $borrowing->returned_at->format('d/m/Y') }}</span>
                        @else
                            <span class="text-gray-300 text-[12px] font-bold">—</span>
                        @endif
                    </td>

                    <!-- Actions -->
                    <td class="px-8 py-5 whitespace-nowrap">
                        <div class="flex items-center justify-end gap-2">
                            @if($borrowing->status === 'pending')
                                {{-- Approve --}}
                                <form action="{{ route('admin.borrowings.approve', $borrowing) }}" method="POST">
                                    @csrf
                                    <button type="submit" title="Approuver l'emprunt"
                                        class="p-2 text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all border-2 border-transparent hover:border-emerald-200">
                                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                {{-- Reject --}}
                                <form action="{{ route('admin.borrowings.destroy', $borrowing) }}" method="POST"
                                    onsubmit="return confirm('Refuser cette demande d\'emprunt ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Refuser la demande"
                                        class="p-2 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition-all border-2 border-transparent hover:border-rose-200">
                                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            @elseif($borrowing->status === 'approved')
                                {{-- Return --}}
                                <form action="{{ route('admin.borrowings.return', $borrowing) }}" method="POST"
                                    onsubmit="return confirm('Confirmer le retour physique de ce livre ?')">
                                    @csrf
                                    <button type="submit" title="Enregistrer le retour"
                                        class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all border-2 border-transparent hover:border-blue-200">
                                        <i data-lucide="corner-up-left" class="w-4 h-4"></i>
                                    </button>
                                </form>

                                {{-- Remind (for overdue) --}}
                                @if($isOverdue)
                                    <form action="{{ route('admin.borrowings.remind', $borrowing) }}" method="POST">
                                        @csrf
                                        <button type="submit" title="Envoyer une relance par email"
                                            class="p-2 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all border-2 border-transparent hover:border-amber-200">
                                            <i data-lucide="bell" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-400 text-[10px] font-black tracking-widest uppercase">Archivé</span>
                            @endif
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
                            <p class="text-gray-400 font-bold text-base italic">Aucun emprunt trouvé</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($borrowings->hasPages())
    <div class="p-6 border-t-2 border-bookly-gray bg-white admin-pagination">
        {{ $borrowings->links('admin.partials.pagination') }}
    </div>
@endif
