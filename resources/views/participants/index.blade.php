@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Participants for {{ $meeting->title }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('participants.create', $meeting) }}" class="btn btn-primary mb-3">Add Participant</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Has Spoken?</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($participants as $participant)
                <tr>
                    <td>{{ $participant->user->name }}</td>
                    <td>
                        <span class="badge {{ $participant->has_spoken ? 'bg-success' : 'bg-secondary' }}">
                            {{ $participant->has_spoken ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('participants.show', [$meeting, $participant]) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('participants.edit', [$meeting, $participant]) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('participants.destroy', [$meeting, $participant]) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Remove this participant?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">No participants added yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
