<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'book'])
            ->latest();

        // Filter by status tab
        $tab = $request->get('tab', 'all');
        if ($tab === 'pending') {
            $query->where('status', 'pending');
        } elseif ($tab === 'approved') {
            $query->where('status', 'approved')
                  ->where(function ($q) {
                      $q->whereNull('borrowed_at')
                        ->orWhere('borrowed_at', '>=', now()->subDays(14));
                  });
        } elseif ($tab === 'overdue') {
            $query->where('status', 'approved')
                  ->whereNotNull('borrowed_at')
                  ->where('borrowed_at', '<', now()->subDays(14));
        } elseif ($tab === 'returned') {
            $query->where('status', 'returned');
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%$search%"))
                  ->orWhereHas('book', fn($b) => $b->where('title', 'like', "%$search%"));
            });
        }

        $borrowings = $query->paginate(12)->withQueryString();

        // Counts for tabs
        $counts = [
            'all'      => Borrowing::count(),
            'pending'  => Borrowing::where('status', 'pending')->count(),
            'approved' => Borrowing::where('status', 'approved')
                                   ->where(function ($q) {
                                       $q->whereNull('borrowed_at')
                                         ->orWhere('borrowed_at', '>=', now()->subDays(14));
                                   })->count(),
            'overdue'  => Borrowing::where('status', 'approved')->whereNotNull('borrowed_at')->where('borrowed_at', '<', now()->subDays(14))->count(),
            'returned' => Borrowing::where('status', 'returned')->count(),
        ];

        if ($request->ajax()) {
            return view('admin.borrowings._table', compact('borrowings', 'tab'))->render();
        }

        return view('admin.borrowings.index', compact('borrowings', 'counts', 'tab'));
    }

    /**
     * Approve a pending borrowing.
     */
    public function approve(Borrowing $borrowing, \App\Services\BorrowingService $service)
    {
        try {
            $service->approve($borrowing);
            return back()->with('success', 'Emprunt approuvé avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Mark borrowing as returned.
     */
    public function returnBook(Borrowing $borrowing, \App\Services\BorrowingService $service)
    {
        try {
            $service->returnBook($borrowing);
            return back()->with('success', 'Retour enregistré avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Send reminder warning to reader.
     */
    public function remind(Borrowing $borrowing, \App\Services\BorrowingService $service)
    {
        try {
            $service->remind($borrowing);
            return back()->with('success', 'Rappel envoyé au lecteur avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject / Delete a pending borrowing.
     */
    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete();

        return back()->with('success', 'Demande supprimée.');
    }
}
