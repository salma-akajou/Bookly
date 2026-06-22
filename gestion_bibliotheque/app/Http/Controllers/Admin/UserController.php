<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

// Controller for managing library users
class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the users.
     *
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $users = $this->service->getUsersForManagement($search);

        if ($request->ajax()) {
            return view('admin.users._list', compact('users'))->render();
        }

        return view('admin.users.index', compact('users'));
    }

    /**
     * Get borrowing history of a specific user.
     *
     * @param User $user
     * @return mixed
     */
    public function borrowings(User $user)
    {
        $borrowings = $this->service->getUserBorrowingsHistory($user);
        $comments = $user->comments()->with('book')->orderBy('created_at', 'desc')->get();
        return view('admin.users._borrowings', compact('user', 'borrowings', 'comments'))->render();
    }

    /**
     * Remove the specified user from storage.
     *
     * @param User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        try {
            $this->service->deleteUser($user);
            return back()->with('success', "L'utilisateur a été supprimé avec succès.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
