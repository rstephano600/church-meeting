@extends('layouts.app')

@section('page-title', 'Meeting Requests Management')

@section('content')
<div class="meeting-requests-container">
    <!-- Header Section -->
    <div class="page-header">
        <h1>Meeting Requests Management</h1>
        <p>Manage speaking requests and raise hand approvals</p>
    </div>

    {{-- Success/Info alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Meeting Selector Card -->
    <div class="content-card">
        <div class="card-header">
            <h3><i class="fas fa-filter me-2"></i>Select Meeting</h3>
        </div>
        <form method="GET" action="{{ route('meetingRequests.index') }}" class="meeting-selector-form">
            <div class="form-group">
                <label class="form-label">Choose a meeting to manage requests:</label>
                <select name="meeting_id" class="form-select meeting-select" onchange="this.form.submit()">
                    <option value="">-- Select Meeting --</option>
                    @foreach($meetings as $m)
                        <option value="{{ $m->id }}" {{ $selectedMeetingId == $m->id ? 'selected' : '' }}>
                            {{ $m->title }} ({{ ucfirst($m->status) }})
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    @if($selectedMeetingId)
    <!-- Requests Management Section -->
    <div class="content-card">
        <div class="card-header">
            <div class="header-content">
                <h3>
                    <i class="fas fa-hand-paper me-2"></i>
                    Speaking Requests for: {{ $meetings->firstWhere('id', $selectedMeetingId)?->title }}
                </h3>
                <div class="request-stats">
                    <span class="stat total-requests">
                        <i class="fas fa-users me-1"></i>
                        Total: {{ $requests->count() }}
                    </span>
                    <span class="stat pending-requests">
                        <i class="fas fa-clock me-1"></i>
                        Pending: {{ $requests->where('status', 'pending')->count() }}
                    </span>
                </div>
            </div>
        </div>

        @if($requests->count() > 0)
        <div class="requests-container">
            <!-- Pending Requests (Priority Section) -->
            @if($requests->where('status', 'pending')->count() > 0)
            <div class="requests-section pending-section">
                <div class="section-header">
                    <h4>
                        <i class="fas fa-clock text-warning me-2"></i>
                        Pending Approval
                        <span class="badge bg-warning">{{ $requests->where('status', 'pending')->count() }}</span>
                    </h4>
                    <div class="section-actions">
                        <small>Sorted by request time (oldest first)</small>
                    </div>
                </div>
                
                <!-- Compact Pending Requests List -->
                <div class="compact-list">
                    @foreach($requests->where('status', 'pending')->sortBy('created_at') as $req)
                    <div class="request-item compact-item pending-compact" data-request-id="{{ $req->id }}">
                        <div class="compact-user-info">
                            <div class="compact-avatar pending">
                                {{ strtoupper(substr($req->user->name, 0, 1)) }}
                            </div>
                            <div class="compact-details">
                                <div class="compact-main-line">
                                    <span class="compact-name">{{ $req->user->name }}</span>
                                    <span class="compact-meta">{{ $req->user->church_name }} • {{ $req->user->location }}</span>
                                </div>
                                <div class="compact-secondary-line">
                                    <span class="compact-time">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $req->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="compact-actions">
                            <form action="{{ route('meetingRequests.approve', $req) }}" method="POST" class="action-form-compact">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm btn-approve-compact" title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form action="{{ route('meetingRequests.reject', $req) }}" method="POST" class="action-form-compact">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm btn-reject-compact" title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Approved Requests -->
            @if($requests->where('status', 'approved')->count() > 0)
            <div class="requests-section approved-section">
                <div class="section-header">
                    <h4>
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Approved Requests
                        <span class="badge bg-success">{{ $requests->where('status', 'approved')->count() }}</span>
                    </h4>
                </div>
                
                <!-- Compact Approved Requests List -->
                <div class="compact-list">
                    @foreach($requests->where('status', 'approved')->sortByDesc('updated_at') as $req)
                    <div class="request-item compact-item approved-compact">
                        <div class="compact-user-info">
                            <div class="compact-avatar approved">
                                {{ strtoupper(substr($req->user->name, 0, 1)) }}
                            </div>
                            <div class="compact-details">
                                <div class="compact-main-line">
                                    <span class="compact-name">{{ $req->user->name }}</span>
                                    <span class="compact-meta">{{ $req->user->church_name }} • {{ $req->user->location }}</span>
                                </div>
                                <div class="compact-secondary-line">
                                    <span class="compact-time">
                                        <i class="fas fa-check me-1"></i>
                                        Approved {{ $req->updated_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="compact-status">
                            <span class="status-badge compact-badge approved">
                                Approved
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Rejected Requests -->
            @if($requests->where('status', 'rejected')->count() > 0)
            <div class="requests-section rejected-section">
                <div class="section-header">
                    <h4>
                        <i class="fas fa-times-circle text-danger me-2"></i>
                        Rejected Requests
                        <span class="badge bg-danger">{{ $requests->where('status', 'rejected')->count() }}</span>
                    </h4>
                </div>
                
                <!-- Compact Rejected Requests List -->
                <div class="compact-list">
                    @foreach($requests->where('status', 'rejected')->sortByDesc('updated_at') as $req)
                    <div class="request-item compact-item rejected-compact">
                        <div class="compact-user-info">
                            <div class="compact-avatar rejected">
                                {{ strtoupper(substr($req->user->name, 0, 1)) }}
                            </div>
                            <div class="compact-details">
                                <div class="compact-main-line">
                                    <span class="compact-name">{{ $req->user->name }}</span>
                                    <span class="compact-meta">{{ $req->user->church_name }} • {{ $req->user->location }}</span>
                                </div>
                                <div class="compact-secondary-line">
                                    <span class="compact-time">
                                        <i class="fas fa-times me-1"></i>
                                        Rejected {{ $req->updated_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="compact-status">
                            <span class="status-badge compact-badge rejected">
                                Rejected
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-hand-paper empty-icon"></i>
            <h4>No Requests Found</h4>
            <p>There are no speaking requests for this meeting yet.</p>
        </div>
        @endif
    </div>
    @else
    <!-- No Meeting Selected State -->
    <div class="empty-state">
        <i class="fas fa-hand-paper empty-icon"></i>
        <h4>Select a Meeting</h4>
        <p>Choose a meeting from the dropdown above to view and manage speaking requests.</p>
    </div>
    @endif
</div>

<style>
    .meeting-requests-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Page Header */
    .page-header {
        margin-bottom: 2rem;
        text-align: center;
    }

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .page-header p {
        color: #6b7280;
        font-size: 1.1rem;
    }

    /* Content Cards */
    .content-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
    }

    .card-header {
        padding: 1.5rem 1.5rem 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .card-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .request-stats {
        display: flex;
        gap: 1.5rem;
    }

    .stat {
        display: flex;
        align-items: center;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .total-requests { color: #6b7280; }
    .pending-requests { color: #f59e0b; }

    /* Meeting Selector */
    .meeting-selector-form {
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.5rem;
        display: block;
    }

    .meeting-select {
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s;
    }

    .meeting-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 109, 167, 0.1);
    }

    /* Requests Sections */
    .requests-container {
        padding: 1.5rem;
    }

    .requests-section {
        margin-bottom: 2rem;
    }

    .requests-section:last-child {
        margin-bottom: 0;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-header h4 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .section-actions {
        color: #6b7280;
        font-size: 0.875rem;
    }

    /* Compact Requests List */
    .compact-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .request-item.compact-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1rem;
        background: #f8f9fa;
        border-radius: 6px;
        min-height: auto;
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
    }

    .pending-compact {
        border-left-color: #f59e0b;
        background: linear-gradient(135deg, #fffbeb, #fff);
    }

    .approved-compact {
        border-left-color: #10b981;
        background: linear-gradient(135deg, #f0fdf4, #fff);
    }

    .rejected-compact {
        border-left-color: #ef4444;
        background: linear-gradient(135deg, #fef2f2, #fff);
    }

    .compact-user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
        min-width: 0;
    }

    .compact-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .compact-avatar.pending { background: var(--primary); }
    .compact-avatar.approved { background: #10b981; }
    .compact-avatar.rejected { background: #ef4444; }

    .compact-details {
        flex: 1;
        min-width: 0;
    }

    .compact-main-line {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.25rem;
        flex-wrap: wrap;
    }

    .compact-name {
        font-weight: 600;
        color: #1f2937;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .compact-meta {
        color: #6b7280;
        font-size: 0.8rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .compact-secondary-line {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .compact-time {
        color: #6b7280;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
    }

    .compact-actions {
        display: flex;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .action-form-compact {
        margin: 0;
    }

    .btn-approve-compact, .btn-reject-compact {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 0.8rem;
        transition: all 0.2s;
    }

    .btn-approve-compact:hover {
        background: #059669;
        border-color: #059669;
        transform: scale(1.1);
    }

    .btn-reject-compact:hover {
        background: #dc2626;
        border-color: #dc2626;
        transform: scale(1.1);
    }

    .compact-status {
        flex-shrink: 0;
        margin-left: 0.75rem;
    }

    .status-badge.compact-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        min-width: auto;
    }

    .status-badge.compact-badge.approved {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.compact-badge.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Hover effects for better interaction */
    .request-item.compact-item:hover {
        transform: translateX(2px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .pending-compact:hover {
        background: linear-gradient(135deg, #fef3c7, #fff);
    }

    /* Empty States */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #6b7280;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #d1d5db;
    }

    .empty-state h4 {
        color: #374151;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .empty-state p {
        margin-bottom: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .meeting-requests-container {
            padding: 0 0.5rem;
        }

        .page-header h1 {
            font-size: 1.75rem;
        }

        .header-content {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .request-stats {
            justify-content: center;
        }

        .compact-main-line {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        
        .compact-secondary-line {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        
        .request-item.compact-item {
            padding: 0.625rem 0.75rem;
        }

        .compact-actions {
            gap: 0.25rem;
        }
    }

    @media (max-width: 480px) {
        .content-card {
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1.25rem 1.25rem 0.75rem;
        }

        .requests-container {
            padding: 1.25rem;
        }

        .compact-user-info {
            gap: 0.5rem;
        }
        
        .compact-avatar {
            width: 28px;
            height: 28px;
        }
        
        .compact-name {
            font-size: 0.85rem;
        }
        
        .compact-meta, .compact-time {
            font-size: 0.75rem;
        }
        
        .status-badge.compact-badge {
            padding: 0.2rem 0.4rem;
            font-size: 0.65rem;
        }

        .btn-approve-compact, .btn-reject-compact {
            width: 28px;
            height: 28px;
            font-size: 0.7rem;
        }
    }

    /* Ultra compact for very large lists */
    @media (max-width: 360px) {
        .request-item.compact-item {
            padding: 0.5rem 0.75rem;
        }

        .compact-avatar {
            width: 24px;
            height: 24px;
            font-size: 0.7rem;
        }

        .compact-name {
            font-size: 0.8rem;
        }

        .compact-meta {
            font-size: 0.7rem;
        }

        .compact-time {
            font-size: 0.65rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add confirmation for reject actions
        const rejectButtons = document.querySelectorAll('.btn-reject-compact');
        rejectButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to reject this speaking request?')) {
                    e.preventDefault();
                }
            });
        });

        // Add loading states to approve/reject buttons
        const actionForms = document.querySelectorAll('.action-form-compact');
        actionForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('button[type="submit"]');
                const originalHtml = button.innerHTML;
                
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.disabled = true;
                
                // Revert after 5 seconds (fallback)
                setTimeout(() => {
                    button.innerHTML = originalHtml;
                    button.disabled = false;
                }, 5000);
            });
        });

        // Auto-refresh page every 30 seconds to show new requests
        setInterval(() => {
            if (document.querySelector('.pending-section')) {
                window.location.reload();
            }
        }, 30000);

        // Add visual feedback for pending requests
        const pendingItems = document.querySelectorAll('.pending-compact');
        pendingItems.forEach(item => {
            item.addEventListener('click', function(e) {
                if (!e.target.closest('form')) {
                    this.style.transform = 'scale(1.02)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                }
            });
        });
    });
</script>
@endsection