<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            [
                'label' => 'Users',
                'value' => User::count(),
                'detail' => 'Active CRM accounts',
            ],
            [
                'label' => 'Admins Online',
                'value' => 3,
                'detail' => 'Current back office operators',
            ],
            [
                'label' => 'Pending Tasks',
                'value' => 12,
                'detail' => 'Follow-ups scheduled today',
            ],
            [
                'label' => 'Conversion Rate',
                'value' => '18.4%',
                'detail' => 'Weekly sales pipeline close rate',
            ],
        ];

        $recentUsers = User::query()
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'created_at']);

        return view('dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
        ]);
    }
}