@extends('layouts.dashboard')

@section('title', 'User Dashboard')
@section('page_title', 'User Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Complaints</p>
                    <h4 class="mb-0">{{ $stats['total'] }}</h4>
                </div>
                <span class="metric-icon bg-primary-subtle text-primary"><i class="bi bi-files"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Pending</p>
                    <h4 class="mb-0">{{ $stats['pending'] }}</h4>
                </div>
                <span class="metric-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">In Progress</p>
                    <h4 class="mb-0">{{ $stats['in_progress'] }}</h4>
                </div>
                <span class="metric-icon bg-info-subtle text-info"><i class="bi bi-gear"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Resolved</p>
                    <h4 class="mb-0">{{ $stats['resolved'] }}</h4>
                </div>
                <span class="metric-icon bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Recent Complaints</h6>
        <a href="{{ route('user.complaints.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i>New Complaint</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($recentComplaints as $complaint)
                <tr>
                    <td>{{ $complaint->title }}</td>
                    <td>{{ $complaint->category }}</td>
                    <td>
                        <span class="badge {{ $complaint->status === 'Pending' ? 'text-bg-warning' : ($complaint->status === 'In Progress' ? 'text-bg-info' : 'text-bg-success') }}">
                            {{ $complaint->status }}
                        </span>
                    </td>
                    <td><span class="badge text-bg-secondary">{{ $complaint->priority }}</span></td>
                    <td>{{ $complaint->created_at->format('d M Y, h:i A') }}</td>
                    <td><a href="{{ route('user.complaints.show', $complaint) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No complaints submitted yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
