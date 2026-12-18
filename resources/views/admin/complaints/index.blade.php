@extends('layouts.dashboard')

@section('title', 'All Complaints')
@section('page_title', 'All Complaints')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.complaints.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Filter by Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach($statusOptions as $status)
                        <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Apply</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($complaints as $complaint)
                <tr>
                    <td>#{{ $complaint->id }}</td>
                    <td>{{ $complaint->user->name }}</td>
                    <td>{{ $complaint->title }}</td>
                    <td>{{ $complaint->category }}</td>
                    <td>
                        <span class="badge {{ $complaint->status === 'Pending' ? 'text-bg-warning' : ($complaint->status === 'In Progress' ? 'text-bg-info' : 'text-bg-success') }}">
                            {{ $complaint->status }}
                        </span>
                    </td>
                    <td><span class="badge text-bg-dark">{{ $complaint->priority }}</span></td>
                    <td>{{ $complaint->created_at->format('d M Y, h:i A') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.complaints.show', $complaint) }}" class="btn btn-sm btn-outline-secondary">Details</a>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateComplaint{{ $complaint->id }}">Update</button>
                    </td>
                </tr>

                <div class="modal fade" id="updateComplaint{{ $complaint->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Complaint #{{ $complaint->id }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select" required>
                                            @foreach($statusOptions as $status)
                                                <option value="{{ $status }}" @selected($complaint->status === $status)>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Priority</label>
                                        <select name="priority" class="form-select" required>
                                            @foreach($priorityOptions as $priority)
                                                <option value="{{ $priority }}" @selected($complaint->priority === $priority)>{{ $priority }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Admin Remark</label>
                                        <textarea name="admin_remark" rows="3" class="form-control">{{ $complaint->admin_remark }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">No complaints found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $complaints->links() }}</div>
</div>
@endsection
