@extends('layouts.dashboard')

@section('title', 'My Complaints')
@section('page_title', 'My Complaints')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Complaint History</h6>
        <a href="{{ route('user.complaints.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i>Submit Complaint</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Created</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($complaints as $complaint)
                <tr>
                    <td>{{ $complaint->id }}</td>
                    <td>{{ $complaint->title }}</td>
                    <td>{{ $complaint->category }}</td>
                    <td>
                        <span class="badge {{ $complaint->status === 'Pending' ? 'text-bg-warning' : ($complaint->status === 'In Progress' ? 'text-bg-info' : 'text-bg-success') }}">
                            {{ $complaint->status }}
                        </span>
                    </td>
                    <td><span class="badge text-bg-dark">{{ $complaint->priority }}</span></td>
                    <td>{{ $complaint->created_at->format('d M Y, h:i A') }}</td>
                    <td><a href="{{ route('user.complaints.show', $complaint) }}" class="btn btn-sm btn-outline-primary">Details</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">No complaints found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $complaints->links() }}</div>
</div>
@endsection
