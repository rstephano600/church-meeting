@extends('layouts.app')

@section('page-title', $meeting->title)

@section('content')
<div class="meeting-details-container">
    <!-- Meeting Header -->
    <div class="meeting-header-card">
        <div class="meeting-header-content">
            <div class="meeting-title-section">
                <h1>{{ $meeting->title }}</h1>
                <div class="meeting-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-circle"></i>
                        <span>Created by: {{ $meeting->creator->name }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span>Start: {{ $meeting->start_time ? $meeting->start_time->format('M j, Y H:i') : '-' }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-flag-checkered"></i>
                        <span>End: {{ $meeting->end_time ? $meeting->end_time->format('M j, Y H:i') : '-' }}</span>
                    </div>
                </div>
            </div>
            <div class="meeting-status-section">
                <span class="status-badge status-{{ $meeting->status }}">
                    {{ ucfirst($meeting->status) }}
                </span>
                @if($meeting->status == 'upcoming')
                    <form method="POST" action="{{ route('meetings.start', $meeting) }}" class="meeting-action-form">
                        @csrf
                        <button class="btn btn-success btn-start">
                            <i class="fas fa-play me-2"></i>Start Meeting
                        </button>
                    </form>
                @elseif($meeting->status == 'ongoing')
                    <form method="POST" action="{{ route('meetings.end', $meeting) }}" class="meeting-action-form">
                        @csrf
                        <button class="btn btn-danger btn-end">
                            <i class="fas fa-stop me-2"></i>End Meeting
                        </button>
                    </form>
                @endif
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

    <div class="meeting-content-grid">
        <!-- Agendas Section -->
        {{-- Agendas Section --}}
<section class="meeting-section">
    <div class="section-header">
        <h3><i class="fas fa-list-alt me-2"></i>Agendas</h3>
        <span class="badge bg-primary">{{ $meeting->agendas->count() }}</span>
    </div>

    <div class="agendas-list">
        @forelse($meeting->agendas as $agenda)
        <div class="agenda-item">
            <div class="agenda-content">
                <span class="agenda-text">{{ $agenda->agenda }}</span>
                <span class="agenda-status status-{{ $agenda->status }}">
                    {{ ucfirst($agenda->status) }}
                </span>
            </div>
            @if($agenda->status == 'undiscussed' && $meeting->status == 'ongoing')
            <form method="POST" action="{{ route('agenda.mark', $agenda) }}" class="agenda-action">
                @csrf
                <button class="btn btn-primary btn-sm">
                    <i class="fas fa-check me-1"></i>Mark Discussed
                </button>
            </form>
            @endif
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-list-ul empty-icon"></i>
            <p>No agendas added yet</p>
        </div>
        @endforelse
    </div>

    @if($meeting->status == 'upcoming' || $meeting->status == 'ongoing')
    <form method="POST" action="{{ route('meetings.addAgenda', $meeting) }}" class="add-agenda-form">
        @csrf
        <div class="input-group">
            <input type="text" name="agenda" class="form-control" placeholder="Add new agenda item..." required>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add
            </button>
        </div>
    </form>
    @endif
</section>
        <!-- Participants Section -->
        <section class="meeting-section">
            <div class="section-header">
                <h3><i class="fas fa-users me-2"></i>Participants</h3>
                <span class="badge bg-success">{{ $meeting->participants->count() }}</span>
            </div>

            <div class="participants-list">
                @forelse($meeting->participants as $participant)
                <div class="participant-card">
                    <div class="participant-info">
                        <div class="participant-avatar">
                            {{ strtoupper(substr($participant->user->name, 0, 1)) }}
                        </div>
                        <div class="participant-details">
                            <div class="participant-name">{{ $participant->user->name }}</div>
                            <div class="participant-email">{{ $participant->user->email }}</div>
                        </div>
                    </div>
                    <div class="participant-actions">
                        <span class="speaking-status {{ $participant->has_spoken ? 'has-spoken' : 'not-spoken' }}">
                            <i class="fas fa-{{ $participant->has_spoken ? 'check' : 'clock' }} me-1"></i>
                            {{ $participant->has_spoken ? 'Spoken' : 'Waiting' }}
                        </span>
                        <div class="action-buttons">
                            <form action="{{ route('participants.update', [$meeting, $participant]) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="has_spoken" value="{{ $participant->has_spoken ? 0 : 1 }}">
                                <button class="btn btn-sm {{ $participant->has_spoken ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                    {{ $participant->has_spoken ? 'Undo' : 'Mark Spoken' }}
                                </button>
                            </form>
                            <form action="{{ route('participants.destroy', [$meeting, $participant]) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this participant?')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="fas fa-users-slash empty-icon"></i>
                    <p>No participants yet</p>
                </div>
                @endforelse
            </div>

            <!-- Add Participant Form -->
            <form action="{{ route('participants.store', $meeting) }}" method="POST" class="add-participant-form">
                @csrf
                <div class="input-group">
                    <select name="user_id" class="form-control" required>
                        <option value="">-- Select User to Add --</option>
                        @foreach($users as $user)
                            @if(!$meeting->participants->contains('user_id', $user->id))
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endif
                        @endforeach
                    </select>
                    <button class="btn btn-success">
                        <i class="fas fa-user-plus me-1"></i>Add
                    </button>
                </div>
            </form>
        </section>
    </div>

    <!-- Contributions Section -->
    <section class="meeting-section contributions-section">
        <div class="section-header">
            <h3><i class="fas fa-comments me-2"></i>Meeting Contributions</h3>
            <span class="badge bg-info">{{ $meeting->records->count() }}</span>
        </div>

        @if($meeting->records->count() > 0)
        <div class="contributions-list">
            @foreach($meeting->records as $record)
            <div class="contribution-card">
                <div class="contribution-header">
                    <div class="speaker-info">
                        <div class="speaker-avatar">
                            {{ strtoupper(substr($record->user?->name ?? 'G', 0, 1)) }}
                        </div>
                        <div class="speaker-details">
                            <div class="speaker-name">{{ $record->user?->name ?? 'Guest' }}</div>
                            <div class="contribution-time">{{ $record->created_at->format('M j, H:i') }}</div>
                        </div>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'secretary', 'chairperson']))
                    <form method="POST" action="{{ route('meetingRecords.destroy', $record) }}" class="delete-contribution">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this contribution?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
                <div class="contribution-content">
                    {{ $record->contribution }}
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-comments empty-icon"></i>
            <p>No contributions recorded yet</p>
        </div>
        @endif

        @if(in_array(auth()->user()->role, ['admin', 'secretary', 'chairperson']))
        <form method="POST" action="{{ route('meetingRecords.store', $meeting) }}" class="record-contribution-form">
            @csrf
            <div class="form-group">
                <label class="form-label">Speaker</label>
                <div class="speaker-search-container">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="speakerSearch" class="form-control search-input" 
                               placeholder="Search participants by name..." autocomplete="off">
                        <button type="button" class="clear-search" id="clearSpeakerSearch">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <select name="user_id" id="speakerSelect" class="form-control mt-2" required>
                        <option value="">-- Select Speaker --</option>
                        @foreach($meeting->participants as $participant)
                            <option value="{{ $participant->user->id }}" 
                                    data-search="{{ strtolower($participant->user->name) }} {{ strtolower($participant->user->email) }}">
                                {{ $participant->user->name }} ({{ $participant->user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Contribution</label>
                <textarea name="contribution" class="form-control" placeholder="Record the speaker's contribution..." 
                          rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-record">
                <i class="fas fa-save me-2"></i>Record Contribution
            </button>
        </form>
        @endif
    </section>
</div>

<style>
    .meeting-details-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Meeting Header */
    .meeting-header-card {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .meeting-header-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .meeting-title-section h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: white;
    }

    .meeting-meta {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        opacity: 0.9;
    }

    .meeting-status-section {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 1rem;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.875rem;
    }

    .status-upcoming { background: rgba(255, 255, 255, 0.2); }
    .status-ongoing { background: #10b981; }
    .status-completed { background: #6b7280; }

    .meeting-action-form {
        margin: 0;
    }

    .btn-start, .btn-end {
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }

    /* Content Grid */
    .meeting-content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    /* Sections */
    .meeting-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .section-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
        display: flex;
        align-items: center;
    }

    /* Agendas */
    .agendas-list {
        margin-bottom: 1.5rem;
    }

    .agenda-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        transition: all 0.2s;
    }

    .agenda-item:hover {
        border-color: var(--primary);
    }

    .agenda-content {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }

    .agenda-text {
        flex: 1;
        font-weight: 500;
    }

    .agenda-status {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-discussed { background: #d1fae5; color: #065f46; }
    .status-undiscussed { background: #fef3c7; color: #92400e; }

    .add-agenda-form {
        margin-top: 1rem;
    }

    /* Participants */
    .participants-list {
        margin-bottom: 1.5rem;
        max-height: 400px;
        overflow-y: auto;
    }

    .participant-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        transition: all 0.2s;
    }

    .participant-card:hover {
        border-color: var(--primary);
    }

    .participant-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }

    .participant-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .participant-details {
        flex: 1;
    }

    .participant-name {
        font-weight: 600;
        color: #1f2937;
    }

    .participant-email {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .participant-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .speaking-status {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .has-spoken { background: #d1fae5; color: #065f46; }
    .not-spoken { background: #f3f4f6; color: #6b7280; }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    /* Contributions */
    .contributions-section {
        grid-column: 1 / -1;
    }

    .contributions-list {
        margin-bottom: 2rem;
    }

    .contribution-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border-left: 4px solid var(--primary);
    }

    .contribution-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .speaker-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .speaker-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }

    .speaker-name {
        font-weight: 600;
        color: #1f2937;
    }

    .contribution-time {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .contribution-content {
        color: #374151;
        line-height: 1.6;
        white-space: pre-wrap;
    }

    /* Forms */
    .input-group {
        display: flex;
        gap: 0.5rem;
    }

    .input-group .form-control {
        flex: 1;
    }

    /* Speaker Search */
    .speaker-search-container {
        position: relative;
    }

    .search-input-group {
        position: relative;
    }

    .search-input {
        padding-left: 2.5rem;
        padding-right: 2.5rem;
    }

    .search-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
    }

    .clear-search {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
        border-radius: 4px;
    }

    .clear-search:hover {
        background: #f3f4f6;
        color: #374151;
    }

    /* Empty States */
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #6b7280;
    }

    .empty-icon {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: #d1d5db;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .meeting-details-container {
            padding: 0 0.5rem;
        }

        .meeting-header-card {
            padding: 1.5rem;
        }

        .meeting-header-content {
            flex-direction: column;
            align-items: stretch;
            gap: 1.5rem;
        }

        .meeting-title-section h1 {
            font-size: 1.5rem;
        }

        .meeting-status-section {
            align-items: stretch;
        }

        .meeting-content-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .agenda-item, .participant-card {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .agenda-content, .participant-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .participant-actions {
            justify-content: space-between;
        }

        .input-group {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .meeting-header-card {
            padding: 1.25rem;
        }

        .meeting-section {
            padding: 1.25rem;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .action-buttons .btn {
            width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Speaker Search Functionality
        const speakerSearch = document.getElementById('speakerSearch');
        const speakerSelect = document.getElementById('speakerSelect');
        const clearSearch = document.getElementById('clearSpeakerSearch');
        const speakerOptions = Array.from(speakerSelect.options).slice(1); // Exclude first option

        speakerSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            speakerOptions.forEach(option => {
                const searchText = option.dataset.search;
                if (searchText.includes(searchTerm)) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });

            // Show/hide select based on search
            if (searchTerm.length > 0) {
                speakerSelect.size = Math.min(speakerOptions.filter(opt => opt.style.display !== 'none').length + 1, 6);
                speakerSelect.style.display = 'block';
            } else {
                speakerSelect.size = 1;
                speakerSelect.style.display = 'block';
            }
        });

        clearSearch.addEventListener('click', function() {
            speakerSearch.value = '';
            speakerSelect.size = 1;
            speakerOptions.forEach(option => option.style.display = '');
            speakerSearch.focus();
        });

        // Auto-select when typing and pressing enter
        speakerSearch.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const visibleOptions = speakerOptions.filter(opt => opt.style.display !== 'none');
                if (visibleOptions.length === 1) {
                    visibleOptions[0].selected = true;
                }
            }
        });

        // Update search when selection changes
        speakerSelect.addEventListener('change', function() {
            if (this.value) {
                const selectedOption = this.options[this.selectedIndex];
                speakerSearch.value = selectedOption.text.split(' (')[0]; // Set search to name only
            }
        });

        // Form submission handling
        const recordForm = document.querySelector('.record-contribution-form');
        if (recordForm) {
            recordForm.addEventListener('submit', function(e) {
                const speakerSelect = this.querySelector('select[name="user_id"]');
                const contributionText = this.querySelector('textarea[name="contribution"]');
                
                if (!speakerSelect.value) {
                    e.preventDefault();
                    alert('Please select a speaker for this contribution.');
                    speakerSelect.focus();
                    return;
                }
                
                if (!contributionText.value.trim()) {
                    e.preventDefault();
                    alert('Please enter the contribution text.');
                    contributionText.focus();
                    return;
                }

                // Show loading state
                const submitBtn = this.querySelector('.btn-record');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Recording...';
                submitBtn.disabled = true;

                // Revert after 5 seconds (fallback)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            });
        }

        // Auto-focus search on mobile when opening contribution form
        if (window.innerWidth < 768) {
            const contributionForm = document.querySelector('.record-contribution-form');
            if (contributionForm) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            speakerSearch.focus();
                            observer.disconnect();
                        }
                    });
                });
                observer.observe(contributionForm);
            }
        }
    });
</script>
@endsection