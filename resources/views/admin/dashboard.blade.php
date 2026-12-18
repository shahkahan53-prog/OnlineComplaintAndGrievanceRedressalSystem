@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('page_title', 'Admin Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card border-0 shadow-sm bg-primary-subtle">
            <div class="card-body">
                <p class="text-muted mb-1">Total Complaints</p>
                <h3 class="mb-0">{{ $stats['total'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card border-0 shadow-sm bg-warning-subtle">
            <div class="card-body">
                <p class="text-muted mb-1">Pending</p>
                <h3 class="mb-0">{{ $stats['pending'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card border-0 shadow-sm bg-info-subtle">
            <div class="card-body">
                <p class="text-muted mb-1">In Progress</p>
                <h3 class="mb-0">{{ $stats['in_progress'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card metric-card border-0 shadow-sm bg-success-subtle">
            <div class="card-body">
                <p class="text-muted mb-1">Resolved</p>
                <h3 class="mb-0">{{ $stats['resolved'] }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Recent Complaints</h6>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
            @forelse($recentComplaints as $complaint)
                <tr>
                    <td>#{{ $complaint->id }}</td>
                    <td>{{ $complaint->user->name }}</td>
                    <td>{{ $complaint->title }}</td>
                    <td><span class="badge {{ $complaint->status === 'Pending' ? 'text-bg-warning' : ($complaint->status === 'In Progress' ? 'text-bg-info' : 'text-bg-success') }}">{{ $complaint->status }}</span></td>
                    <td><span class="badge text-bg-dark">{{ $complaint->priority }}</span></td>
                    <td>{{ $complaint->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">No recent complaints available.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
