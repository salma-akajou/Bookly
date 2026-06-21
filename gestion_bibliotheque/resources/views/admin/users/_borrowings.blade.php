@if($borrowings->isEmpty() && $comments->isEmpty())
    <div class="py-12 text-center text-gray-400 italic text-sm">
        Ce lecteur n'a effectué aucun emprunt ni rédigé aucun commentaire pour le moment.
    </div>
@else
    <div x-data="{ tab: 'borrowings' }">
        <!-- Tabs Navigation -->
        <div class="flex border-b-2 border-bookly-gray mb-6">
            <button type="button" @click="tab = 'borrowings'"
                :class="tab === 'borrowings' ? 'border-bookly-olive text-bookly-olive border-b-2 font-black' : 'text-gray-400 hover:text-bookly-black font-bold'"
                class="flex-1 py-3 text-center text-xs uppercase tracking-wider transition-all focus:outline-none -mb-[2px]">
                Emprunts ({{ $borrowings->count() }})
            </button>
            <button type="button" @click="tab = 'comments'"
                :class="tab === 'comments' ? 'border-bookly-olive text-bookly-olive border-b-2 font-black' : 'text-gray-400 hover:text-bookly-black font-bold'"
                class="flex-1 py-3 text-center text-xs uppercase tracking-wider transition-all focus:outline-none -mb-[2px]">
                Avis & Commentaires ({{ $comments->count() }})
            </button>
        </div>

        <!-- Tab Content: Borrowings -->
        <div x-show="tab === 'borrowings'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
            @if($borrowings->isEmpty())
                <div class="py-12 text-center text-gray-400 italic text-sm">
                    Ce lecteur n'a effectué aucun emprunt pour le moment.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($borrowings as $borrowing)
                        @php
                            $book = $borrowing->book;
                            $hasCover = false;
                            $coverUrl = '';
                            if ($book->cover_image) {
                                if (filter_var($book->cover_image, FILTER_VALIDATE_URL) || str_starts_with($book->cover_image, 'http://') || str_starts_with($book->cover_image, 'https://')) {
                                    $hasCover = true;
                                    $coverUrl = $book->cover_image;
                                } elseif (\Storage::disk('public')->exists($book->cover_image)) {
                                    $hasCover = true;
                                    $coverUrl = asset('storage/' . $book->cover_image);
                                }
                            }

                            // Determine precise status and badge classes
                            $badgeText = '';
                            $badgeClass = '';
                            if ($borrowing->status === 'pending') {
                                $badgeText = 'En attente';
                                $badgeClass = 'bg-amber-50 text-amber-600 border border-amber-200';
                            } elseif ($borrowing->status === 'returned') {
                                $badgeText = 'Retourné';
                                $badgeClass = 'bg-gray-100 text-gray-500 border border-gray-250';
                            } elseif ($borrowing->status === 'approved') {
                                // Check if late (14 days limit)
                                $dueDate = $borrowing->borrowed_at ? $borrowing->borrowed_at->copy()->addDays(14) : null;
                                if ($dueDate && $dueDate->isPast()) {
                                    $badgeText = 'En retard';
                                    $badgeClass = 'bg-rose-50 text-rose-600 border border-rose-250 animate-pulse font-black';
                                } else {
                                    $daysLeft = $dueDate ? (int) now()->diffInDays($dueDate, false) : 0;
                                    if ($daysLeft <= 3) {
                                        $badgeText = 'Urgent (' . $daysLeft . 'j restant' . ($daysLeft > 1 ? 's' : '') . ')';
                                        $badgeClass = 'bg-orange-50 text-orange-600 border border-orange-200';
                                    } else {
                                        $badgeText = 'En cours (' . $daysLeft . 'j restant' . ($daysLeft > 1 ? 's' : '') . ')';
                                        $badgeClass = 'bg-emerald-50 text-emerald-600 border border-emerald-200';
                                    }
                                }
                            }
                        @endphp
                        <div class="flex items-center justify-between p-3.5 bg-bookly-gray/30 border border-bookly-gray rounded-2xl gap-4">
                            <!-- Book detail (Left) -->
                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                @if($hasCover)
                                    <img class="w-8 h-11 object-cover rounded shadow-sm border border-gray-200 flex-shrink-0" src="{{ $coverUrl }}" alt="{{ $book->title }}">
                                @else
                                    <div class="w-8 h-11 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 rounded shadow-sm border border-slate-200 flex items-center justify-center flex-shrink-0">
                                        <i data-lucide="book" class="w-4 h-4 opacity-60"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-xs font-black text-bookly-black truncate" title="{{ $book->title }}">{{ $book->title }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 mt-0.5 truncate">par {{ $book->author }}</p>
                                </div>
                            </div>

                            <!-- Dates (Middle) -->
                            <div class="text-right shrink-0 min-w-[130px]">
                                <p class="text-[10px] text-gray-500 font-bold">
                                    Emprunt : 
                                    <span class="text-bookly-black font-black">
                                        {{ $borrowing->borrowed_at ? $borrowing->borrowed_at->format('d/m/Y') : ($borrowing->created_at ? $borrowing->created_at->format('d/m/Y') : '-') }}
                                    </span>
                                </p>
                                <p class="text-[10px] text-gray-500 font-bold mt-1">
                                    Retour : 
                                    <span class="text-bookly-black font-black">
                                        {{ $borrowing->returned_at ? $borrowing->returned_at->format('d/m/Y') : 'Non restitué' }}
                                    </span>
                                </p>
                            </div>

                            <!-- Status Badge (Right) -->
                            <div class="shrink-0 w-28 text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider leading-none {{ $badgeClass }}">
                                    {{ $badgeText }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Tab Content: Comments -->
        <div x-show="tab === 'comments'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
            @if($comments->isEmpty())
                <div class="py-12 text-center text-gray-400 italic text-sm">
                    Ce lecteur n'a rédigé aucun avis ou commentaire pour le moment.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($comments as $comment)
                        @php
                            $book = $comment->book;
                            $hasCover = false;
                            $coverUrl = '';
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
                        <div class="p-4 bg-bookly-gray/30 border border-bookly-gray rounded-2xl space-y-3">
                            <div class="flex items-center justify-between gap-4">
                                <!-- Book detail (Left) -->
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    @if($hasCover)
                                        <img class="w-8 h-11 object-cover rounded shadow-sm border border-gray-200 flex-shrink-0" src="{{ $coverUrl }}" alt="{{ $book->title }}">
                                    @else
                                        <div class="w-8 h-11 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 rounded shadow-sm border border-slate-200 flex items-center justify-center flex-shrink-0">
                                            <i data-lucide="book" class="w-4 h-4 opacity-60"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-xs font-black text-bookly-black truncate" title="{{ $book->title }}">{{ $book->title }}</p>
                                        <p class="text-[10px] font-bold text-gray-400 mt-0.5 truncate">par {{ $book->author }}</p>
                                    </div>
                                </div>

                                <!-- Rating & Status Badge (Right) -->
                                <div class="flex flex-col items-end shrink-0 gap-1.5">
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $comment->rating)
                                                <i data-lucide="star" class="w-3.5 h-3.5" style="fill: #FBBF24; stroke: #FBBF24;"></i>
                                            @else
                                                <i data-lucide="star" class="w-3.5 h-3.5" style="fill: transparent; stroke: #E5E7EB;"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    @if(!$comment->is_approved)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-600 text-[8px] font-black border border-amber-200 tracking-wider uppercase">
                                            En attente
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[8px] font-black border border-emerald-200 tracking-wider uppercase">
                                            Approuvé
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Comment Content -->
                            <div class="bg-white rounded-xl p-3 border border-bookly-gray/50 text-[13px] text-gray-600 italic leading-relaxed relative pl-6">
                                <span class="absolute left-2 top-2 text-bookly-olive/20 text-2xl font-serif leading-none">&ldquo;</span>
                                {{ $comment->content }}
                                <span class="text-bookly-olive/20 text-2xl font-serif leading-none">&rdquo;</span>
                                <div class="text-[9px] text-gray-400 font-bold mt-2 text-right">
                                    Rédigé le {{ $comment->created_at->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endif
