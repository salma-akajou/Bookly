<?php

namespace App\Services;

use App\Models\Comment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CommentService
{
    /**
     * Get paginated comments filtered by tab and search keyword.
     *
     * @param string $tab
     * @param string|null $search
     * @return LengthAwarePaginator
     */
    public function getModeratedComments(string $tab, ?string $search = null): LengthAwarePaginator
    {
        $query = Comment::with(['user', 'book'])->latest();

        // Filter by tab
        if ($tab === 'pending') {
            $query->where('is_approved', false);
        } elseif ($tab === 'approved') {
            $query->where('is_approved', true);
        }

        // Filter by search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', "%$search%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%"))
                  ->orWhereHas('book', fn($b) => $b->where('title', 'like', "%$search%"));
            });
        }

        return $query->paginate(9)->withQueryString();
    }

    /**
     * Approve a comment so it becomes publicly visible.
     *
     * @param Comment $comment
     * @return Comment
     */
    public function approve(Comment $comment): Comment
    {
        $comment->update(['is_approved' => true]);
        return $comment;
    }

    /**
     * Delete a comment (reject it or moderate it).
     *
     * @param Comment $comment
     * @return bool|null
     */
    public function delete(Comment $comment): ?bool
    {
        return $comment->delete();
    }

    /**
     * Get comments counts for index page tabs.
     *
     * @return array
     */
    public function getCounts(): array
    {
        return [
            'all' => Comment::count(),
            'pending' => Comment::where('is_approved', false)->count(),
            'approved' => Comment::where('is_approved', true)->count(),
        ];
    }
}
