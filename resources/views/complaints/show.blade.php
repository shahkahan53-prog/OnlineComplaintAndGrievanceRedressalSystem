@extends('layouts.dashboard')

@section('title', 'Complaint Details')
@section('page_title', 'Complaint Details')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $complaint->title }}</h6>
                <span class="badge {{ $complaint->status === 'Pending' ? 'text-bg-warning' : ($complaint->status === 'In Progress' ? 'text-bg-info' : 'text-bg-success') }}">{{ $complaint->status }}</span>
            </div>
            <div class="card-body">
                <p class="text-muted mb-2">Category: <strong>{{ $complaint->category }}</strong></p>
                <p class="text-muted mb-3">Priority: <span class="badge text-bg-secondary">{{ $complaint->priority }}</span></p>
                <p>{{ $complaint->description }}</p>

                @if($complaint->attachment)
                    <a class="btn btn-outline-secondary btn-sm" href="{{ asset('storage/' . $complaint->attachment) }}" target="_blank">
                        <i class="bi bi-paperclip me-1"></i>View Attachment
                    </a>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white"><h6 class="mb-0">Status Timeline</h6></div>
            <div class="card-body">
                @php
                    $currentIndex = array_search($complaint->status, $statusSteps, true);
                @endphp
                <div class="timeline">
                    @foreach($statusSteps as $stepIndex => $step)
                        <div class="timeline-step {{ $stepIndex <= $currentIndex ? 'active' : '' }}">
                            <span class="timeline-dot"></span>
                            <span>{{ $step }}</span>
                        </div>
                        @if(!$loop->last)
                            <span class="timeline-divider"></span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><h6 class="mb-0">Complaint Meta</h6></div>
            <div class="card-body">
                <p class="mb-2"><strong>Complaint ID:</strong> #{{ $complaint->id }}</p>
                <p class="mb-2"><strong>Submitted By:</strong> {{ $complaint->user->name }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $complaint->user->email }}</p>
                <p class="mb-2"><strong>Created At:</strong> {{ $complaint->created_at->format('d M Y, h:i A') }}</p>
                <p class="mb-0"><strong>Admin Remark:</strong><br>{{ $complaint->admin_remark ?: 'No remarks yet.' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
