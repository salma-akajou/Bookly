<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of moderated comments.
     *
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'all');
        $search = $request->get('search');

        $comments = $this->service->getModeratedComments($tab, $search);
        $counts = $this->service->getCounts();

        if ($request->ajax()) {
            return view('admin.comments._list', compact('comments', 'tab'))->render();
        }

        return view('admin.comments.index', compact('comments', 'counts', 'tab'));
    }

    /**
     * Approve a comment.
     *
     * @param Comment $comment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(Comment $comment)
    {
        try {
            $this->service->approve($comment);
            return back()->with('success', 'Commentaire approuvé et visible publiquement.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete/Reject a comment.
     *
     * @param Comment $comment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Comment $comment)
    {
        try {
            $this->service->delete($comment);
            return back()->with('success', 'Commentaire supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
