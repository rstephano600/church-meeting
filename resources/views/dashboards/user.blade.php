@extends('layouts.app')

@section('page-title', 'My Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-card">
        <div class="welcome-content">
            <h2>Welcome, {{ auth()->user()->name }}! 👋</h2>
            <p>Here's an overview of your meetings and available sessions</p>
        </div>
        <div class="welcome-stats">
            <div class="stat-item">
                <div class="stat-number">{{ $meetings->count() }}</div>
                <div class="stat-label">Available Meetings</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $myMeetings->count() }}</div>
                <div class="stat-label">My Meetings</div>
            </div>
        </div>
    </div>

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

    <!-- Available Meetings Section -->
    <section class="meetings-section">
        <div class="section-header">
            <h3><i class="fas fa-calendar-plus me-2"></i>Available Meetings to Join</h3>
            <span class="badge bg-primary">{{ $meetings->count() }}</span>
        </div>

        @if($meetings->count() > 0)
        <div class="meetings-grid">
            @foreach($meetings as $meeting)
            <div class="meeting-card">
                <div class="meeting-header">
                    <h4 class="meeting-title">{{ $meeting->title }}</h4>
                    <span class="status-badge status-{{ $meeting->status }}">{{ ucfirst($meeting->status) }}</span>
                </div>
                
                <div class="meeting-details">
                    <div class="detail-item">
                        <i class="fas fa-clock"></i>
                        <span>{{ $meeting->start_time?->format('M j, Y H:i') ?? 'Not scheduled' }}</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-users"></i>
                        <span>{{ $meeting->participants_count ?? 0 }} participants</span>
                    </div>
                </div>

                <div class="meeting-actions">
                    <form action="{{ route('meetings.join', $meeting) }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-join">
                            <i class="fas fa-sign-in-alt me-2"></i>Join Meeting
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-times empty-icon"></i>
            <h4>No Meetings Available</h4>
            <p>There are no meetings available to join at the moment.</p>
        </div>
        @endif
    </section>

    <!-- My Meetings Section -->
    <section class="meetings-section">
        <div class="section-header">
            <h3><i class="fas fa-calendar-check me-2"></i>My Meetings</h3>
            <span class="badge bg-success">{{ $myMeetings->count() }}</span>
        </div>

        @if($myMeetings->count() > 0)
        <div class="meetings-grid">
            @foreach($myMeetings as $meeting)
            <div class="meeting-card">
                <div class="meeting-header">
                    <h4 class="meeting-title">{{ $meeting->title }}</h4>
                    <span class="status-badge status-{{ $meeting->status }}">{{ ucfirst($meeting->status) }}</span>
                </div>
                
                <div class="meeting-details">
                    <div class="detail-item">
                        <i class="fas fa-clock"></i>
                        <span>{{ $meeting->start_time?->format('M j, Y H:i') ?? 'Not scheduled' }}</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-user-check"></i>
                        <span>You are participating</span>
                    </div>
                </div>

                <div class="meeting-actions">
                    <form action="{{ route('meetings.raiseHand', $meeting) }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-raise-hand">
                            <i class="fas fa-hand-paper me-2"></i>Raise Hand
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-plus empty-icon"></i>
            <h4>No Meetings Joined</h4>
            <p>You haven't joined any meetings yet. Join available meetings to get started.</p>
        </div>
        @endif
    </section>
</div>

<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Welcome Card */
    .welcome-card {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .welcome-content h2 {
        font-size: 1.75rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .welcome-content p {
        opacity: 0.9;
        margin: 0;
    }

    .welcome-stats {
        display: flex;
        gap: 2rem;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        opacity: 0.8;
        margin-top: 0.25rem;
    }

    /* Sections */
    .meetings-section {
        margin-bottom: 3rem;
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: between;
        margin-bottom: 1.5rem;
        gap: 1rem;
    }

    .section-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
        display: flex;
        align-items: center;
    }

    /* Meetings Grid */
    .meetings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    /* Meeting Cards */
    .meeting-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .meeting-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .meeting-header {
        display: flex;
        justify-content: between;
        align-items: flex-start;
        margin-bottom: 1rem;
        gap: 1rem;
    }

    .meeting-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
        flex: 1;
        line-height: 1.4;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-scheduled { background: #d1fae5; color: #065f46; }
    .status-active { background: #dbeafe; color: #1e40af; }
    .status-completed { background: #f3f4f6; color: #374151; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }

    .meeting-details {
        flex: 1;
        margin-bottom: 1.5rem;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        color: #64748b;
        font-size: 0.9rem;
    }

    .detail-item i {
        width: 16px;
        color: var(--primary);
    }

    .meeting-actions {
        margin-top: auto;
    }

    .btn-join, .btn-raise-hand {
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-join:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(74, 109, 167, 0.3);
    }

    .btn-raise-hand:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
    }

    /* Empty States */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        background: white;
        border-radius: 12px;
        border: 2px dashed #e2e8f0;
    }

    .empty-icon {
        font-size: 3rem;
        color: #cbd5e0;
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        color: #4a5568;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #718096;
        margin: 0;
    }

    /* Alerts */
    .alert {
        border-radius: 8px;
        border: none;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 0 0.5rem;
        }

        .welcome-card {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .welcome-content h2 {
            font-size: 1.5rem;
        }

        .welcome-stats {
            gap: 1.5rem;
        }

        .stat-number {
            font-size: 1.75rem;
        }

        .meetings-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .meeting-card {
            padding: 1.25rem;
        }

        .meeting-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .section-header h3 {
            font-size: 1.25rem;
        }
    }

    @media (max-width: 480px) {
        .welcome-card {
            text-align: center;
        }

        .welcome-stats {
            justify-content: center;
        }

        .meeting-title {
            font-size: 1rem;
        }

        .detail-item {
            font-size: 0.85rem;
        }

        .btn-join, .btn-raise-hand {
            padding: 0.625rem 0.75rem;
            font-size: 0.9rem;
        }
    }
</style>

<script>
    // Add some interactive features
    document.addEventListener('DOMContentLoaded', function() {
        // Add loading states to buttons
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('button[type="submit"]');
                if (button) {
                    const originalText = button.innerHTML;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                    button.disabled = true;
                    
                    // Revert after 5 seconds if still processing (fallback)
                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.disabled = false;
                    }, 5000);
                }
            });
        });

        // Add animation to cards when they come into view
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe meeting cards
        document.querySelectorAll('.meeting-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endsection