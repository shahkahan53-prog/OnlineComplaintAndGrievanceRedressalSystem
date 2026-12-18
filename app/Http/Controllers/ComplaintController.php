<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = $request->user()
            ->complaints()
            ->latest()
            ->paginate(10);

        return view('user.complaints.index', [
            'complaints' => $complaints,
        ]);
    }

    public function create(): View
    {
        return view('user.complaints.create', [
            'categories' => Complaint::CATEGORIES,
            'priorities' => Complaint::PRIORITIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'in:'.implode(',', Complaint::CATEGORIES)],
            'priority' => ['required', 'in:'.implode(',', Complaint::PRIORITIES)],
            'attachment' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,pdf,doc,docx'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('complaints', 'public');
        }

        $validated['status'] = 'Pending';

        $request->user()->complaints()->create($validated);

        return redirect()
            ->route('user.complaints.index')
            ->with('success', 'Complaint submitted successfully.');
    }

    public function show(Request $request, Complaint $complaint): View
    {
        abort_unless($complaint->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        return view('complaints.show', [
            'complaint' => $complaint->load('user'),
            'statusSteps' => Complaint::STATUSES,
        ]);
    }
}
