@extends('layouts.app')

@section('content')
<div class="container">
    <h2>User Profile</h2>

    <a href="{{ route('users.index') }}" class="btn btn-secondary mb-3">← Back to Users</a>

    <!-- Profile Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="card-title">{{ $user->name }}</h4>
            <p class="card-text"><strong>Username:</strong> {{ $user->username }}</p>
            <p class="card-text"><strong>Email:</strong> {{ $user->email }}</p>
            <p class="card-text"><strong>Phone:</strong> {{ $user->phone ?? '-' }}</p>
            <p class="card-text"><strong>Church:</strong> {{ $user->church_name ?? '-' }}</p>
            <p class="card-text"><strong>Location:</strong> {{ $user->location ?? '-' }}</p>
            <p class="card-text">
                <strong>Role:</strong>
                <span class="badge bg-primary text-uppercase">{{ $user->role }}</span>
            </p>
            <p class="card-text"><strong>Profile:</strong><br>
                {{ $user->profile ?? 'No profile description' }}
            </p>

            <p class="card-text"><strong>Joined System:</strong> {{ $user->created_at->format('M d, Y H:i') }}</p>
            <p class="card-text"><strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y H:i') }}</p>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this user?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    <!-- Related Data -->
    <div class="row">
        <!-- Meetings Created -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Meetings Created ({{ $user->meetings->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($user->meetings->isEmpty())
                        <p class="text-muted">No meetings created.</p>
                    @else
                        <ul class="list-group">
                            @foreach($user->meetings as $meeting)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('meetings.show', $meeting) }}">
                                        {{ $meeting->title }}
                                    </a>
                                    <span class="badge bg-secondary">{{ ucfirst($meeting->status) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <!-- Meetings Participated -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Meetings Participated ({{ $user->meetingParticipations->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($user->meetingParticipations->isEmpty())
                        <p class="text-muted">No participations recorded.</p>
                    @else
                        <ul class="list-group">
                            @foreach($user->meetingParticipations as $participant)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('meetings.show', $participant->meeting) }}">
                                        {{ $participant->meeting->title }}
                                    </a>
                                    <span class="badge bg-info">Joined</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <!-- Spoken Contributions -->
<div class="col-12">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Spoken Contributions ({{ $user->meetingRecords->count() }})</h5>
        </div>
        <div class="card-body">
            @if($user->meetingRecords->isEmpty())
                <p class="text-muted">No contributions recorded.</p>
            @else
                <ul class="list-group">
                    @foreach($user->meetingRecords as $record)
                        <li class="list-group-item">
                            <strong>
                                <a href="{{ route('meetings.show', $record->meeting_id) }}">
                                    {{ $record->meeting->title }}
                                </a>:
                            </strong>
                            <span>{{ $record->contribution }}</span>
                            <small class="text-muted d-block">
                                {{ $record->created_at->format('M d, Y H:i') }}
                            </small>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

    </div>
</div>
@endsection
