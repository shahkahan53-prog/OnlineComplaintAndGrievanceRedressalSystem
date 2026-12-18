@extends('layouts.dashboard')

@section('title', 'Reports')
@section('page_title', 'Reports')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Complaints</p>
                <h3 class="mb-0">{{ $total }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0">Complaints by Status</h6></div>
            <ul class="list-group list-group-flush">
                @forelse($byStatus as $status => $count)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $status }}</span>
                        <span class="badge text-bg-primary">{{ $count }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No data available</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0">Complaints by Category</h6></div>
            <ul class="list-group list-group-flush">
                @forelse($byCategory as $category => $count)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $category }}</span>
                        <span class="badge text-bg-secondary">{{ $count }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No data available</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
