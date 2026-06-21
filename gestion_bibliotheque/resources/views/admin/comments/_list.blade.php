@php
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
@endphp

@if($comments->isEmpty())
    <div class="bg-white rounded-[2rem] border-2 border-bookly-gray p-20 text-center shadow-sm">
        <div class="flex flex-col items-center">
            <div class="w-16 h-16 rounded-full bg-bookly-gray flex items-center justify-center mb-4">
                <i data-lucide="message-square-off" class="w-8 h-8 text-gray-300"></i>
            </div>
            <p class="text-gray-400 font-bold text-base italic">Aucun commentaire trouvé</p>
        </div>
    </div>
@else
    <div class="flex flex-col gap-4">
        @foreach($comments as $comment)
            @php
                $initials = mb_strtoupper(mb_substr($comment->user->name, 0, 1));
                $avatarClass = $avatarColors[$initials] ?? 'bg-slate-100 text-slate-700 border-slate-200';

                // Check cover image
                $hasCover = false;
                $coverUrl = '';
                $book = $comment->book;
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
            <div class="bg-white rounded-3xl border-2 border-bookly-gray p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                
                <!-- Section 1: User details, rating & meta (Left) -->
                <div class="flex items-start gap-4 min-w-[240px] max-w-[280px]">
                    <div class="w-12 h-12 rounded-full border flex items-center justify-center text-[15px] font-black shrink-0 {{ $avatarClass }}">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0 space-y-1">
                        <p class="text-sm font-black text-bookly-black leading-tight truncate">{{ $comment->user->name }}</p>
                        <p class="text-[11px] font-bold text-gray-400 truncate">{{ $comment->user->email }}</p>
                        
                        <!-- Stars rating -->
                        <div class="flex items-center gap-0.5 pt-0.5 shrink-0">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $comment->rating)
                                    <i data-lucide="star" class="w-3.5 h-3.5" style="fill: #FBBF24; stroke: #FBBF24;"></i>
                                @else
                                    <i data-lucide="star" class="w-3.5 h-3.5" style="fill: transparent; stroke: #E5E7EB;"></i>
                                @endif
                            @endfor
                        </div>

                        <!-- Date and Status Badge -->
                        <div class="flex items-center gap-2 pt-1">
                            <span class="text-[10px] font-black text-gray-400">
                                {{ $comment->created_at->diffForHumans() }}
                            </span>
                            @if(!$comment->is_approved)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-600 text-[8px] font-black border border-amber-200 tracking-wider uppercase animate-pulse">
                                    En attente
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[8px] font-black border border-emerald-200 tracking-wider uppercase">
                                    Approuvé
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Divider for larger screens -->
                <div class="hidden lg:block w-0.5 bg-bookly-gray self-stretch"></div>

                <!-- Section 2: Comment Content (Middle) -->
                <div class="flex-1 min-w-0 py-2">
                    <p class="text-[14px] text-gray-600 font-medium leading-relaxed italic relative pl-4">
                        <span class="absolute left-0 top-0 text-bookly-olive/20 text-3xl font-serif leading-none">&ldquo;</span>
                        {{ $comment->content }}
                        <span class="text-bookly-olive/20 text-3xl font-serif leading-none">&rdquo;</span>
                    </p>
                </div>

                <!-- Divider for larger screens -->
                <div class="hidden lg:block w-0.5 bg-bookly-gray self-stretch"></div>

                <!-- Section 3: Book Context & Moderate Actions (Right) -->
                <div class="flex items-center gap-6 min-w-[320px] justify-between self-stretch lg:self-auto">
                    <!-- Book block link style -->
                    <div class="flex items-center gap-3 bg-bookly-gray/30 p-2.5 rounded-xl border border-bookly-gray/10 w-48 shrink-0">
                        @if($hasCover)
                            <img class="w-8 h-11 object-cover rounded shadow-sm border border-gray-150 flex-shrink-0" src="{{ $coverUrl }}" alt="{{ $book->title }}">
                        @else
                            <div class="w-8 h-11 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 rounded shadow-sm border border-slate-200 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="book" class="w-4 h-4 opacity-60"></i>
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-[11px] font-black text-bookly-black truncate" title="{{ $book->title }}">{{ $book->title }}</p>
                            <p class="text-[9px] font-bold text-gray-400 mt-0.5 truncate">par {{ $book->author }}</p>
                        </div>
                    </div>

                    <!-- Moderate Actions -->
                    <div class="flex items-center gap-2">
                        @if(!$comment->is_approved)
                            <!-- Approve button -->
                            <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                                @csrf
                                <button type="submit" title="Approuver le commentaire"
                                    class="p-2 rounded-xl text-emerald-600 hover:bg-emerald-50 border-2 border-emerald-100 hover:border-emerald-200 transition-all shadow-sm bg-white">
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                </button>
                            </form>
                        @endif

                        <!-- Delete button -->
                        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST"
                            onsubmit="return confirm('Supprimer définitivement ce commentaire de la plateforme ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Supprimer le commentaire"
                                class="p-2 rounded-xl text-rose-500 hover:bg-rose-50 border-2 border-rose-100 hover:border-rose-200 transition-all shadow-sm bg-white">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($comments->hasPages())
        <div class="mt-8 p-6 border-2 border-bookly-gray rounded-3xl bg-white admin-pagination">
            {{ $comments->links('admin.partials.pagination') }}
        </div>
    @endif
@endif
