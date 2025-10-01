@extends('layouts.app')

@section('page-title', 'Admin Dashboard')

@section('content')
<div class="dashboard-admin">
    <!-- Welcome and Stats Section -->
    <div class="welcome-card">
        <div class="welcome-content">
            <h2>Welcome, {{ auth()->user()->name }}! 👋</h2>
            <p>Manage meetings, participants, and church activities</p>
        </div>
        <!-- <div class="welcome-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number">{{ $meetings->count() }}</div>
                    <div class="stat-label">Total Meetings</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number">{{ $totalParticipants ?? 0 }}</div>
                    <div class="stat-label">Total Participants</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number">{{ $upcomingMeetings ?? 0 }}</div>
                    <div class="stat-label">Upcoming</div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions-section">
        <div class="section-header">
            <h3>Quick Actions</h3>
        </div>
        <div class="actions-grid">
            <a href="{{ route('meetings.create') }}" class="action-card">
                <div class="action-icon create-meeting">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="action-content">
                    <h4>Create Meeting</h4>
                    <p>Schedule a new church meeting</p>
                </div>
            </a>
            
            <a href="{{ route('meetingRequests.index') }}" class="action-card">
                <div class="action-icon manage-requests">
                    <i class="fas fa-inbox"></i>
                </div>
                <div class="action-content">
                    <h4>Meeting Requests</h4>
                    <p>Manage member requests</p>
                </div>
            </a>
            
            <a href="{{ route('users.index') }}" class="action-card">
                <div class="action-icon view-members">
                    <i class="fas fa-user-friends"></i>
                </div>
                <div class="action-content">
                    <h4>View Members</h4>
                    <p>Manage church members</p>
                </div>
            </a>
            
            <a href="#" class="action-card">
                <div class="action-icon generate-reports">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="action-content">
                    <h4>Reports</h4>
                    <p>Generate meeting reports</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="search-filters-section">
        <div class="search-box-container">
            <div class="search-input-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="meetingSearch" placeholder="Search meetings by title, status, or date..." class="search-input">
                <button class="clear-search" id="clearSearch">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <div class="filters-container">
            <select id="statusFilter" class="filter-select">
                <option value="">All Status</option>
                <option value="scheduled">Scheduled</option>
                <option value="active">Active</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            
            <select id="dateFilter" class="filter-select">
                <option value="">All Dates</option>
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
                <option value="upcoming">Upcoming</option>
                <option value="past">Past Meetings</option>
            </select>
            
            <button class="btn btn-outline-secondary" id="resetFilters">
                <i class="fas fa-redo"></i> Reset
            </button>
        </div>
    </div>

    <!-- Meetings Section -->
    <section class="meetings-section">
        <div class="section-header">
            <h3>All Meetings</h3>
            <div class="section-actions">
                <span class="meeting-count">{{ $meetings->count() }} meetings</span>
                <div class="view-toggle">
                    <button class="view-btn active" data-view="grid">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="view-btn" data-view="list">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        @if($meetings->count() > 0)
        <div class="meetings-container" id="meetingsContainer">
            <!-- Grid View -->
            <div class="meetings-grid view-content active" id="gridView">
                @foreach($meetings as $meeting)
                <div class="meeting-card" data-status="{{ $meeting->status }}" data-date="{{ $meeting->start_time?->format('Y-m-d') }}">
                    <div class="meeting-header">
                        <h4 class="meeting-title">{{ $meeting->title }}</h4>
                        <span class="status-badge status-{{ $meeting->status }}">
                            {{ ucfirst($meeting->status) }}
                        </span>
                    </div>
                    
                    <div class="meeting-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ $meeting->start_time?->format('M j, Y H:i') ?? 'Not scheduled' }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>{{ $meeting->participants->count() }} participants</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-user-tie"></i>
                            <span>Created by: {{ $meeting->creator->name ?? 'System' }}</span>
                        </div>
                    </div>

                    <div class="meeting-actions">
                        <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-info btn-sm action-btn">
                            <i class="fas fa-eye"></i>
                            <span>View</span>
                        </a>
                        <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-warning btn-sm action-btn">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </a>
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm action-btn delete-btn">
                                <i class="fas fa-trash"></i>
                                <span>Delete</span>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- List View -->
            <div class="meetings-list view-content" id="listView">
                <div class="list-header">
                    <div class="list-column">Meeting Title</div>
                    <div class="list-column">Status</div>
                    <div class="list-column">Date & Time</div>
                    <div class="list-column">Participants</div>
                    <div class="list-column">Actions</div>
                </div>
                <div class="list-body">
                    @foreach($meetings as $meeting)
                    <div class="list-row" data-status="{{ $meeting->status }}" data-date="{{ $meeting->start_time?->format('Y-m-d') }}">
                        <div class="list-cell">
                            <strong>{{ $meeting->title }}</strong>
                        </div>
                        <div class="list-cell">
                            <span class="status-badge status-{{ $meeting->status }}">
                                {{ ucfirst($meeting->status) }}
                            </span>
                        </div>
                        <div class="list-cell">
                            {{ $meeting->start_time?->format('M j, Y H:i') ?? '-' }}
                        </div>
                        <div class="list-cell">
                            <span class="participant-count">{{ $meeting->participants->count() }}</span>
                        </div>
                        <div class="list-cell">
                            <div class="action-buttons">
                                <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->user()->role === 'admin')
                                <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm delete-btn">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-times empty-icon"></i>
            <h4>No Meetings Found</h4>
            <p>Get started by creating your first meeting.</p>
            <a href="{{ route('meetings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create First Meeting
            </a>
        </div>
        @endif
    </section>
</div>

<style>
    .dashboard-admin {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Welcome and Stats */
    .welcome-card {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 2rem;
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
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        backdrop-filter: blur(10px);
    }

    .stat-icon {
        font-size: 1.5rem;
        opacity: 0.9;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        opacity: 0.8;
        margin-top: 0.25rem;
    }

    /* Quick Actions */
    .quick-actions-section {
        margin-bottom: 2rem;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .action-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        text-decoration: none;
        color: inherit;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border-color: var(--primary);
        color: inherit;
    }

    .action-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .create-meeting { background: linear-gradient(135deg, #10b981, #059669); }
    .manage-requests { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .view-members { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .generate-reports { background: linear-gradient(135deg, #f59e0b, #d97706); }

    .action-content h4 {
        font-weight: 600;
        margin-bottom: 0.25rem;
        color: #1f2937;
    }

    .action-content p {
        color: #6b7280;
        margin: 0;
        font-size: 0.9rem;
    }

    /* Search and Filters */
    .search-filters-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
    }

    .search-input-group {
        position: relative;
        max-width: 500px;
        margin-bottom: 1rem;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 3rem;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 109, 167, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
    }

    .clear-search {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
        border-radius: 4px;
        transition: all 0.2s;
    }

    .clear-search:hover {
        background: #f3f4f6;
        color: #374151;
    }

    .filters-container {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 0.5rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: white;
        font-size: 0.9rem;
        min-width: 150px;
    }

    /* Meetings Section */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .section-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .meeting-count {
        color: #6b7280;
        font-weight: 500;
    }

    .view-toggle {
        display: flex;
        background: #f3f4f6;
        border-radius: 8px;
        padding: 0.25rem;
    }

    .view-btn {
        background: none;
        border: none;
        padding: 0.5rem;
        border-radius: 6px;
        cursor: pointer;
        color: #6b7280;
        transition: all 0.2s;
    }

    .view-btn.active {
        background: white;
        color: var(--primary);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    /* Meetings Grid View */
    .meetings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    .meeting-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .meeting-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .meeting-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        gap: 1rem;
    }

    .meeting-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
        line-height: 1.4;
        flex: 1;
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
        color: #6b7280;
        font-size: 0.9rem;
    }

    .detail-item i {
        width: 16px;
        color: var(--primary);
    }

    .meeting-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .action-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
    }

    /* Meetings List View */
    .meetings-list {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .list-header {
        display: grid;
        grid-template-columns: 2fr 1fr 1.5fr 1fr 1.5fr;
        gap: 1rem;
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        font-weight: 600;
        color: #374151;
        border-bottom: 1px solid #e2e8f0;
    }

    .list-body {
        max-height: 600px;
        overflow-y: auto;
    }

    .list-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1.5fr 1fr 1.5fr;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.2s;
    }

    .list-row:hover {
        background: #f9fafb;
    }

    .list-row:last-child {
        border-bottom: none;
    }

    .list-cell {
        display: flex;
        align-items: center;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .action-buttons .btn {
        padding: 0.375rem 0.75rem;
        font-size: 0.8rem;
    }

    /* View Content Management */
    .view-content {
        display: none;
    }

    .view-content.active {
        display: block;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        background: white;
        border-radius: 12px;
        border: 2px dashed #e2e8f0;
    }

    .empty-icon {
        font-size: 3rem;
        color: #d1d5db;
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #6b7280;
        margin-bottom: 1.5rem;
    }

    /* Delete Button Styles */
    .delete-form {
        display: inline;
    }

    .delete-btn {
        transition: all 0.2s;
    }

    .delete-btn:hover {
        background: #dc3545;
        border-color: #dc3545;
        transform: scale(1.05);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .dashboard-admin {
            padding: 0 0.5rem;
        }

        .welcome-card {
            flex-direction: column;
            text-align: center;
            padding: 1.5rem;
        }

        .welcome-stats {
            justify-content: center;
        }

        .stat-card {
            padding: 1rem;
        }

        .actions-grid {
            grid-template-columns: 1fr;
        }

        .search-filters-section {
            padding: 1rem;
        }

        .filters-container {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-select {
            min-width: auto;
        }

        .section-header {
            flex-direction: column;
            align-items: stretch;
        }

        .section-actions {
            justify-content: space-between;
        }

        .meetings-grid {
            grid-template-columns: 1fr;
        }

        .meeting-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .meeting-actions {
            justify-content: center;
        }

        /* Hide list view on mobile */
        .meetings-list {
            display: none;
        }

        .view-toggle {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .welcome-content h2 {
            font-size: 1.5rem;
        }

        .stat-card {
            flex-direction: column;
            text-align: center;
            gap: 0.5rem;
        }

        .action-card {
            flex-direction: column;
            text-align: center;
            padding: 1.25rem;
        }

        .meeting-card {
            padding: 1.25rem;
        }

        .action-btn span {
            display: none;
        }

        .action-btn {
            padding: 0.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // View Toggle
        const viewButtons = document.querySelectorAll('.view-btn');
        const viewContents = document.querySelectorAll('.view-content');
        
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const viewType = this.dataset.view;
                
                // Update active button
                viewButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Show selected view
                viewContents.forEach(content => {
                    content.classList.remove('active');
                    if (content.id === viewType + 'View') {
                        content.classList.add('active');
                    }
                });
            });
        });

        // Search Functionality
        const searchInput = document.getElementById('meetingSearch');
        const clearSearch = document.getElementById('clearSearch');
        const meetingCards = document.querySelectorAll('.meeting-card, .list-row');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            filterMeetings();
        });

        clearSearch.addEventListener('click', function() {
            searchInput.value = '';
            filterMeetings();
        });

        // Filter Functionality
        const statusFilter = document.getElementById('statusFilter');
        const dateFilter = document.getElementById('dateFilter');
        const resetFilters = document.getElementById('resetFilters');

        statusFilter.addEventListener('change', filterMeetings);
        dateFilter.addEventListener('change', filterMeetings);

        resetFilters.addEventListener('click', function() {
            searchInput.value = '';
            statusFilter.value = '';
            dateFilter.value = '';
            filterMeetings();
        });

        function filterMeetings() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;
            const dateValue = dateFilter.value;
            const today = new Date();
            
            let visibleCount = 0;

            meetingCards.forEach(card => {
                const title = card.querySelector('.meeting-title')?.textContent.toLowerCase() || 
                            card.querySelector('strong')?.textContent.toLowerCase() || '';
                const status = card.dataset.status;
                const meetingDate = card.dataset.date ? new Date(card.dataset.date) : null;
                
                let matchesSearch = title.includes(searchTerm);
                let matchesStatus = !statusValue || status === statusValue;
                let matchesDate = true;

                if (dateValue && meetingDate) {
                    switch(dateValue) {
                        case 'today':
                            matchesDate = meetingDate.toDateString() === today.toDateString();
                            break;
                        case 'week':
                            const weekStart = new Date(today);
                            weekStart.setDate(today.getDate() - today.getDay());
                            const weekEnd = new Date(weekStart);
                            weekEnd.setDate(weekStart.getDate() + 6);
                            matchesDate = meetingDate >= weekStart && meetingDate <= weekEnd;
                            break;
                        case 'month':
                            matchesDate = meetingDate.getMonth() === today.getMonth() && 
                                        meetingDate.getFullYear() === today.getFullYear();
                            break;
                        case 'upcoming':
                            matchesDate = meetingDate >= today;
                            break;
                        case 'past':
                            matchesDate = meetingDate < today;
                            break;
                    }
                }

                if (matchesSearch && matchesStatus && matchesDate) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Update meeting count
            const meetingCount = document.querySelector('.meeting-count');
            if (meetingCount) {
                meetingCount.textContent = `${visibleCount} meetings`;
            }
        }

        // Delete Confirmation
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to delete this meeting? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });

        // Initialize filters
        filterMeetings();
    });
</script>
@endsection