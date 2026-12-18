<?php

namespace App\Http\Controllers\Admin;

use App\Models\Complaint;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ComplaintManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $complaints = Complaint::with('user')
            ->when($status && in_array($status, Complaint::STATUSES, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.complaints.index', [
            'complaints' => $complaints,
            'statusOptions' => Complaint::STATUSES,
            'priorityOptions' => Complaint::PRIORITIES,
            'selectedStatus' => $status,
        ]);
    }

    public function show(Complaint $complaint): View
    {
        return view('complaints.show', [
            'complaint' => $complaint->load('user'),
            'statusSteps' => Complaint::STATUSES,
        ]);
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Complaint::STATUSES)],
            'priority' => ['required', 'in:'.implode(',', Complaint::PRIORITIES)],
            'admin_remark' => ['nullable', 'string', 'max:2000'],
        ]);

        $complaint->update($validated);

        return back()->with('success', 'Complaint status updated successfully.');
    }

    public function reports(): View
    {
        return view('admin.reports.index', [
            'total' => Complaint::count(),
            'byStatus' => Complaint::selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'byCategory' => Complaint::selectRaw('category, COUNT(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
        ]);
    }
}
