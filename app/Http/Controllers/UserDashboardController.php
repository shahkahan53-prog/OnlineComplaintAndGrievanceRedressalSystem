<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $complaintsQuery = $user->complaints();

        $stats = [
            'total' => (clone $complaintsQuery)->count(),
            'pending' => (clone $complaintsQuery)->where('status', 'Pending')->count(),
            'in_progress' => (clone $complaintsQuery)->where('status', 'In Progress')->count(),
            'resolved' => (clone $complaintsQuery)->where('status', 'Resolved')->count(),
        ];

        $recentComplaints = $user->complaints()
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', [
            'stats' => $stats,
            'recentComplaints' => $recentComplaints,
            'statusOptions' => Complaint::STATUSES,
        ]);
    }
}
