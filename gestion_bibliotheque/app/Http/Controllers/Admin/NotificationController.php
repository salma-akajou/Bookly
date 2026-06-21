<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function getLatest()
    {
        // Get recent activities as notifications
        $notifications = Borrowing::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($borrowing) {
                return [
                    'id' => $borrowing->id,
                    'user_name' => "Membre : " . $borrowing->user->name,
                    'book_title' => $borrowing->book->title,
                    'status' => $borrowing->status,
                    'type' => $borrowing->status == 'pending' ? 'alert' : 'info',
                    'message' => $this->formatMessage($borrowing),
                    'time' => $borrowing->created_at->diffForHumans(),
                ];
            });

        return response()->json($notifications);
    }

    private function formatMessage($borrowing)
    {
        if ($borrowing->status == 'pending') {
            return "Demande d'emprunt pour \"{$borrowing->book->title}\"";
        }
        if ($borrowing->status == 'approved') {
            return "Nouveau prêt : \"{$borrowing->book->title}\"";
        }
        return "Retour de \"{$borrowing->book->title}\"";
    }
}
