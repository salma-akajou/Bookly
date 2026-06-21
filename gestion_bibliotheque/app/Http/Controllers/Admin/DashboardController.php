<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $data = $this->dashboardService->getDashboardData();

        return view('admin.dashboard', [
            'stats' => $data['stats'],
            'overdue_list' => $data['overdue_list'],
            'recent_borrowings' => $data['recent_borrowings'],
            'charts' => $data['charts'],
        ]);
    }
}
