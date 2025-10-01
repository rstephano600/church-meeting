@extends('layouts.app')

@section('page-title', 'Meetings Management')

@section('content')
<div class="meetings-container">
    <!-- Header Section -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-text">
                <h1>Meetings Management</h1>
                <p>Create, view, and manage all church meetings</p>
            </div>
            <a href="{{ route('meetings.create') }}" class="btn btn-primary btn-create">
                <i class="fas fa-plus me-2"></i>Create New Meeting
            </a>
        </div>
    </div>

    <!-- Search and Filters Section -->
    <div class="search-filters-card">
        <div class="search-section">
            <div class="search-input-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="meetingSearch" placeholder="Search meetings by title, creator, or status..." class="search-input">
                <button class="clear-search" id="clearSearch">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <div class="filters-section">
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select id="statusFilter" class="filter-select">
                    <option value="">All Status</option>
                    <option value="upcoming">Upcoming</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Sort By</label>
                <select id="sortFilter" class="filter-select">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="title">Title A-Z</option>
                    <option value="start_time">Start Time</option>
                </select>
            </div>

            <button class="btn btn-outline-secondary" id="resetFilters">
                <i class="fas fa-redo me-2"></i>Reset
            </button>
        </div>
    </div>

    <!-- Meetings Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $meetings->total() }}</div>
                <div class="stat-label">Total Meetings</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon upcoming">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $meetings->where('status', 'upcoming')->count() }}</div>
                <div class="stat-label">Upcoming</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon ongoing">
                <i class="fas fa-play-circle"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $meetings->where('status', 'ongoing')->count() }}</div>
                <div class="stat-label">Ongoing</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon completed">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <div class="stat-number">{{ $meetings->where('status', 'completed')->count() }}</div>
                <div class="stat-label">Completed</div>
            </div>
        </div>
    </div>

    <!-- Meetings Grid -->
    <div class="meetings-section">
        <div class="section-header">
            <h3>All Meetings</h3>
            <div class="results-info">
                <span id="resultsCount">{{ $meetings->count() }} meetings</span>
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
        <div class="meetings-content">
            <!-- Grid View -->
            <div class="meetings-grid view-content active" id="gridView">
                @foreach($meetings as $meeting)
                <div class="meeting-card" data-status="{{ $meeting->status }}" data-title="{{ strtolower($meeting->title) }}" data-creator="{{ strtolower($meeting->creator->name) }}">
                    <div class="meeting-header">
                        <div class="meeting-title-section">
                            <h4 class="meeting-title">{{ $meeting->title }}</h4>
                            <span class="status-badge status-{{ $meeting->status }}">
                                {{ ucfirst($meeting->status) }}
                            </span>
                        </div>
                        <div class="meeting-meta">
                            <div class="creator-info">
                                <div class="creator-avatar">
                                    {{ strtoupper(substr($meeting->creator->name, 0, 1)) }}
                                </div>
                                <span class="creator-name">By {{ $meeting->creator->name }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="meeting-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <div class="detail-content">
                                <span class="detail-label">Start</span>
                                <span class="detail-value">{{ $meeting->start_time ? $meeting->start_time->format('M j, Y H:i') : 'Not scheduled' }}</span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-flag-checkered"></i>
                            <div class="detail-content">
                                <span class="detail-label">End</span>
                                <span class="detail-value">{{ $meeting->end_time ? $meeting->end_time->format('M j, Y H:i') : '-' }}</span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <div class="detail-content">
                                <span class="detail-label">Participants</span>
                                <span class="detail-value">{{ $meeting->participants_count ?? 0 }} members</span>
                            </div>
                        </div>
                    </div>

                    <div class="meeting-actions">
                        <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-info btn-action" title="View Meeting">
                            <i class="fas fa-eye"></i>
                            <span>View</span>
                        </a>
                        <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-warning btn-action" title="Edit Meeting">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </a>
                        @if(auth()->user()->role === 'admin' || auth()->user()->id === $meeting->creator_id)
                        <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="delete-form">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-action delete-btn" title="Delete Meeting" onclick="return confirm('Are you sure you want to delete this meeting?')">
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
                    <div class="list-column">Creator</div>
                    <div class="list-column">Status</div>
                    <div class="list-column">Start Time</div>
                    <div class="list-column">Participants</div>
                    <div class="list-column">Actions</div>
                </div>
                <div class="list-body">
                    @foreach($meetings as $meeting)
                    <div class="list-row" data-status="{{ $meeting->status }}" data-title="{{ strtolower($meeting->title) }}" data-creator="{{ strtolower($meeting->creator->name) }}">
                        <div class="list-cell">
                            <strong>{{ $meeting->title }}</strong>
                        </div>
                        <div class="list-cell">
                            <div class="creator-compact">
                                <div class="creator-avatar-sm">
                                    {{ strtoupper(substr($meeting->creator->name, 0, 1)) }}
                                </div>
                                {{ $meeting->creator->name }}
                            </div>
                        </div>
                        <div class="list-cell">
                            <span class="status-badge status-{{ $meeting->status }}">
                                {{ ucfirst($meeting->status) }}
                            </span>
                        </div>
                        <div class="list-cell">
                            {{ $meeting->start_time ? $meeting->start_time->format('M j, Y H:i') : '-' }}
                        </div>
                        <div class="list-cell">
                            <span class="participant-count">{{ $meeting->participants_count ?? 0 }}</span>
                        </div>
                        <div class="list-cell">
                            <div class="action-buttons">
                                <a href="{{ route('meetings.show', $meeting) }}" class="btn btn-info btn-sm" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if(auth()->user()->role === 'admin' || auth()->user()->id === $meeting->creator_id)
                                <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this meeting?')">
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

        <!-- Pagination -->
        <div class="pagination-section">
            {{ $meetings->links() }}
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
    </div>
</div>

<style>
    .meetings-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Page Header */
    .page-header {
        margin-bottom: 2rem;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-text h1 {
        font-size: 2.25rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .header-text p {
        color: #6b7280;
        font-size: 1.1rem;
        margin: 0;
    }

    .btn-create {
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
        white-space: nowrap;
    }

    /* Search and Filters */
    .search-filters-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .search-section {
        margin-bottom: 1.5rem;
    }

    .search-input-group {
        position: relative;
        max-width: 500px;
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

    .filters-section {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-label {
        font-weight: 500;
        color: #374151;
        font-size: 0.875rem;
    }

    .filter-select {
        padding: 0.5rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: white;
        font-size: 0.9rem;
        min-width: 150px;
    }

    /* Statistics Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .stat-icon.total { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .stat-icon.upcoming { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stat-icon.ongoing { background: linear-gradient(135deg, #10b981, #059669); }
    .stat-icon.completed { background: linear-gradient(135deg, #6b7280, #4b5563); }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    /* Meetings Section */
    .meetings-section {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .section-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .results-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    #resultsCount {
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
    .meetings-content {
        padding: 1.5rem;
    }

    .meetings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    .meeting-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .meeting-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border-color: var(--primary);
    }

    .meeting-header {
        margin-bottom: 1.25rem;
    }

    .meeting-title-section {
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

    .status-upcoming { background: #fef3c7; color: #92400e; }
    .status-ongoing { background: #d1fae5; color: #065f46; }
    .status-completed { background: #e5e7eb; color: #374151; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }

    .creator-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .creator-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .creator-name {
        color: #6b7280;
        font-size: 0.875rem;
    }

    .meeting-details {
        flex: 1;
        margin-bottom: 1.5rem;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-item i {
        width: 16px;
        color: var(--primary);
        text-align: center;
    }

    .detail-content {
        flex: 1;
    }

    .detail-label {
        display: block;
        font-size: 0.75rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .detail-value {
        display: block;
        font-weight: 500;
        color: #1f2937;
        font-size: 0.875rem;
    }

    .meeting-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-action {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-action:hover {
        transform: translateY(-1px);
    }

    .delete-form {
        display: inline;
    }

    /* List View */
    .meetings-list {
        background: white;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .list-header {
        display: grid;
        grid-template-columns: 2fr 1.5fr 1fr 1.5fr 1fr 1.5fr;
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
        grid-template-columns: 2fr 1.5fr 1fr 1.5fr 1fr 1.5fr;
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

    .creator-compact {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .creator-avatar-sm {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.7rem;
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

    /* Pagination */
    .pagination-section {
        padding: 1.5rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: center;
    }

    /* Empty State */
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
        margin-bottom: 1.5rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .meetings-container {
            padding: 0 0.5rem;
        }

        .header-content {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .search-filters-card {
            padding: 1.25rem;
        }

        .filters-section {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            width: 100%;
        }

        .filter-select {
            min-width: auto;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .stat-card {
            padding: 1.25rem;
        }

        .meetings-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .results-info {
            justify-content: space-between;
        }

        /* Hide list view on mobile */
        .meetings-list {
            display: none;
        }

        .view-toggle {
            display: none;
        }

        .meeting-actions {
            justify-content: center;
        }

        .btn-action span {
            display: none;
        }

        .btn-action {
            padding: 0.5rem;
        }
    }

    @media (max-width: 480px) {
        .header-text h1 {
            font-size: 1.75rem;
        }

        .stat-card {
            flex-direction: column;
            text-align: center;
            gap: 0.75rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }

        .meeting-title-section {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .creator-info {
            justify-content: center;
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
        const statusFilter = document.getElementById('statusFilter');
        const sortFilter = document.getElementById('sortFilter');
        const resetFilters = document.getElementById('resetFilters');
        
        const meetingCards = document.querySelectorAll('.meeting-card, .list-row');
        const resultsCount = document.getElementById('resultsCount');

        function filterAndSortMeetings() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;
            const sortValue = sortFilter.value;
            
            let visibleItems = [];
            let hiddenCount = 0;

            // Filter meetings
            meetingCards.forEach(card => {
                const title = card.dataset.title;
                const creator = card.dataset.creator;
                const status = card.dataset.status;
                
                const matchesSearch = title.includes(searchTerm) || creator.includes(searchTerm);
                const matchesStatus = !statusValue || status === statusValue;

                if (matchesSearch && matchesStatus) {
                    card.style.display = '';
                    visibleItems.push(card);
                } else {
                    card.style.display = 'none';
                    hiddenCount++;
                }
            });

            // Sort meetings
            if (sortValue === 'title') {
                visibleItems.sort((a, b) => a.dataset.title.localeCompare(b.dataset.title));
            } else if (sortValue === 'start_time') {
                // You would need to add data-start-time attribute for proper sorting
                visibleItems.sort((a, b) => new Date(a.dataset.startTime) - new Date(b.dataset.startTime));
            } else if (sortValue === 'oldest') {
                // Reverse the array for oldest first (assuming original order is newest first)
                visibleItems.reverse();
            }

            // Reorder DOM elements (for grid view)
            if (sortValue !== 'newest') {
                const gridView = document.getElementById('gridView');
                visibleItems.forEach(item => {
                    gridView.appendChild(item);
                });
            }

            // Update results count
            resultsCount.textContent = `${visibleItems.length} meetings${hiddenCount > 0 ? ` (${hiddenCount} hidden)` : ''}`;
        }

        // Event listeners
        searchInput.addEventListener('input', filterAndSortMeetings);
        statusFilter.addEventListener('change', filterAndSortMeetings);
        sortFilter.addEventListener('change', filterAndSortMeetings);

        clearSearch.addEventListener('click', function() {
            searchInput.value = '';
            filterAndSortMeetings();
            searchInput.focus();
        });

        resetFilters.addEventListener('click', function() {
            searchInput.value = '';
            statusFilter.value = '';
            sortFilter.value = 'newest';
            filterAndSortMeetings();
        });

        // Delete confirmation enhancement
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this meeting? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });

        // Initialize filters
        filterAndSortMeetings();
    });
</script>
@endsection