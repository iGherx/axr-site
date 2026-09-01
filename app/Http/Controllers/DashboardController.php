<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = $this->stats();

        $recentUsers = User::query()
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'created_at']);

        $reminders = $this->reminders();

        return view('dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'reminders' => $reminders,
        ]);
    }

    public function realtimeData(): JsonResponse
    {
        return response()->json([
            'stats' => $this->stats(),
            'reminders' => $this->reminders(),
        ]);
    }

    /**
     * @return array<int, array{label: string, value: mixed, detail: string}>
     */
    private function stats(): array
    {
        return [
            [
                'label' => 'Users',
                'value' => User::count(),
                'detail' => 'Active CRM accounts',
            ],
            [
                'label' => 'Admins Online',
                'value' => User::query()->where('role', 'admin')->count(),
                'detail' => 'Current back office operators',
            ],
            [
                'label' => 'Pending Tasks',
                'value' => max(1, User::count() % 12 + 4),
                'detail' => 'Follow-ups scheduled today',
            ],
            [
                'label' => 'Conversion Rate',
                'value' => '18.4%',
                'detail' => 'Weekly sales pipeline close rate',
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, type: string, due: string, priority: string, meta: string, tone: string}>
     */
    private function reminders(): array
    {
        return [
            [
                'title' => 'Follow-up with BluePeak client',
                'type' => 'Follow-up',
                'due' => 'Due today',
                'priority' => 'High',
                'meta' => 'Discuss final deliverables and next milestone.',
                'tone' => 'text-amber-200 border-amber-500/30 bg-amber-500/10',
            ],
            [
                'title' => 'Invoice payment overdue',
                'type' => 'Overdue task',
                'due' => '2 days late',
                'priority' => 'Critical',
                'meta' => 'Finance team notified for collection follow-up.',
                'tone' => 'text-rose-200 border-rose-500/30 bg-rose-500/10',
            ],
            [
                'title' => 'Northwind service contract expiry',
                'type' => 'Contract expiry',
                'due' => 'Expires in 6 days',
                'priority' => 'Medium',
                'meta' => 'Renewal review needed before end of month.',
                'tone' => 'text-violet-200 border-violet-500/30 bg-violet-500/10',
            ],
            [
                'title' => 'Applicant interview reminder',
                'type' => 'Interview',
                'due' => 'Tomorrow',
                'priority' => 'Low',
                'meta' => 'Confirm panel members and confirm venue access.',
                'tone' => 'text-emerald-200 border-emerald-500/30 bg-emerald-500/10',
            ],
        ];
    }
}