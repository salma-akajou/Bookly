<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Get statistics for the dashboard.
     *
     * @return array
     */
    public function getDashboardData(): array
    {
        $stats = [
            'total_books' => Book::count(),
            'active_borrowings' => Borrowing::where('status', 'approved')->whereNull('returned_at')->count(),
            'overdue_borrowings' => Borrowing::where('status', 'approved')
                ->whereNull('returned_at')
                ->where('borrowed_at', '<', Carbon::now()->subDays(14))
                ->count(),
            'total_users' => User::count(),
            'total_comments' => Comment::count(),
        ];

        $overdue_list = Borrowing::with(['user', 'book'])
            ->where('status', 'approved')
            ->whereNull('returned_at')
            ->where('borrowed_at', '<', Carbon::now()->subDays(14))
            ->orderBy('borrowed_at', 'asc')
            ->limit(5)
            ->get();

        $recent_borrowings = Borrowing::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 1. Activity of borrowings (last 6 months)
        $borrowingsHistory = $this->getBorrowingsHistory();

        // 2. Categories breakdown
        $categoriesBreakdown = $this->getCategoriesBreakdown();

        // 3. Availability rate details
        $availability = $this->getAvailabilityDetails();

        // 4. Top books
        $topBooks = $this->getTopBooks();

        return [
            'stats' => $stats,
            'overdue_list' => $overdue_list,
            'recent_borrowings' => $recent_borrowings,
            'charts' => [
                'borrowings_history' => $borrowingsHistory,
                'categories_breakdown' => $categoriesBreakdown,
                'availability' => $availability,
                'top_books' => $topBooks,
            ],
        ];
    }

    private function getBorrowingsHistory(): array
    {
        $months = collect();
        // Setup last 6 months list
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months->put($date->format('Y-m'), [
                'label' => ucfirst($date->translatedFormat('F Y')),
                'count' => 0
            ]);
        }

        // Fetch counts from DB (group by year and month)
        $history = Borrowing::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, count(*) as count")
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->get()
            ->pluck('count', 'month');

        foreach ($history as $month => $count) {
            if ($months->has($month)) {
                $months->put($month, [
                    'label' => $months->get($month)['label'],
                    'count' => (int) $count
                ]);
            }
        }

        return [
            'labels' => $months->pluck('label')->toArray(),
            'data' => $months->pluck('count')->toArray(),
        ];
    }

    private function getCategoriesBreakdown(): array
    {
        $categories = Category::withCount('books')
            ->orderBy('books_count', 'desc')
            ->limit(6)
            ->get();

        return [
            'labels' => $categories->pluck('name')->toArray(),
            'data' => $categories->pluck('books_count')->toArray(),
        ];
    }

    private function getAvailabilityDetails(): array
    {
        $total = (int) Book::sum('total_copies');
        $available = (int) Book::sum('available_copies');
        $borrowed = max(0, $total - $available);

        $rate = $total > 0 ? round(($available / $total) * 100, 1) : 0;

        return [
            'total' => $total,
            'available' => $available,
            'borrowed' => $borrowed,
            'rate' => $rate,
        ];
    }

    private function getTopBooks(): \Illuminate\Database\Eloquent\Collection
    {
        return Book::with('category')
            ->withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->limit(5)
            ->get();
    }
}
