<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UserService
{
    /**
     * Get users with counts for active borrowings, past borrowings, and comments.
     *
     * @param string|null $search
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getUsersForManagement(?string $search = null)
    {
        $currentUserId = auth()->id();

        $query = User::withCount([
            'borrowings as active_borrowings_count' => function ($q) {
                $q->whereIn('status', ['pending', 'approved']);
            },
            'borrowings as past_borrowings_count' => function ($q) {
                $q->where('status', 'returned');
            },
            'comments as comments_count'
        ])
        ->where('id', '!=', $currentUserId) // Don't show the currently logged in admin to prevent self-deletion
        ->orderBy('name', 'asc');

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        return $query->paginate(9);
    }

    /**
     * Get borrowing history for a specific user.
     *
     * @param User $user
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserBorrowingsHistory(User $user)
    {
        return $user->borrowings()
            ->with('book')
            ->orderBy('borrowed_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Delete a user if they have no active borrowings.
     *
     * @param User $user
     * @return void
     * @throws \Exception
     */
    public function deleteUser(User $user)
    {
        // Check for active borrowings (either approved/currently borrowed or pending approval)
        $hasActive = $user->borrowings()
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($hasActive) {
            throw new \Exception("Impossible de supprimer cet utilisateur car il possède des emprunts actifs ou des demandes en cours.");
        }

        // Delete user (cascadeOnDelete in migrations will delete secondary records)
        $user->delete();
    }
}
