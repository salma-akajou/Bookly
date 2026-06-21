<?php

namespace App\Services;

use App\Models\Borrowing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\OverdueReminderMail;

class BorrowingService
{
    /**
     * Approve a pending borrowing request after validating available copies.
     *
     * @param Borrowing $borrowing
     * @throws \Exception
     * @return Borrowing
     */
    public function approve(Borrowing $borrowing): Borrowing
    {
        if ($borrowing->status !== 'pending') {
            throw new \Exception("Cet emprunt ne peut pas être approuvé car son statut actuel est '{$borrowing->status}'.");
        }

        return DB::transaction(function () use ($borrowing) {
            $book = $borrowing->book;

            // Strict Stock Check
            if ($book->available_copies <= 0) {
                throw new \Exception("Le livre '{$book->title}' est actuellement épuisé (stock disponible : 0).");
            }

            $borrowing->update([
                'status' => 'approved',
                'borrowed_at' => now(),
            ]);

            // Decrement copies
            $book->decrement('available_copies');

            Log::info("Borrowing approved for user ID {$borrowing->user_id} and book ID {$borrowing->book_id}.");

            return $borrowing;
        });
    }

    /**
     * Register the physical return of a borrowed book.
     *
     * @param Borrowing $borrowing
     * @throws \Exception
     * @return Borrowing
     */
    public function returnBook(Borrowing $borrowing): Borrowing
    {
        if ($borrowing->status !== 'approved') {
            throw new \Exception("Impossible d'enregistrer le retour car l'emprunt n'est pas en cours (statut actuel : '{$borrowing->status}').");
        }

        return DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'status' => 'returned',
                'returned_at' => now(),
            ]);

            // Increment copies
            $borrowing->book->increment('available_copies');

            Log::info("Book returned for borrowing ID {$borrowing->id}.");

            return $borrowing;
        });
    }

    /**
     * Simulate sending a reminder email to a reader with an overdue borrowing.
     *
     * @param Borrowing $borrowing
     * @throws \Exception
     * @return bool
     */
    public function remind(Borrowing $borrowing): bool
    {
        // Verify borrowing is indeed approved and overdue
        $isOverdue = $borrowing->status === 'approved'
            && $borrowing->borrowed_at
            && $borrowing->borrowed_at->lt(now()->subDays(14));

        if (!$isOverdue) {
            throw new \Exception("Impossible d'envoyer un rappel pour un emprunt non en retard.");
        }

        // Send the real email
        Mail::to($borrowing->user->email)->send(new OverdueReminderMail($borrowing));

        // Log the action for audit
        Log::info("Overdue reminder email sent to {$borrowing->user->email} for book '{$borrowing->book->title}'.");

        return true;
    }
}
