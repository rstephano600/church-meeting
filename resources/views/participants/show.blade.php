@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Participant Details</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>User:</strong> {{ $participant->user->name }} ({{ $participant->user->email }})</p>
            <p><strong>Meeting:</strong> {{ $meeting->title }}</p>
            <p><strong>Has Spoken:</strong> 
                <span class="badge {{ $participant->has_spoken ? 'bg-success' : 'bg-secondary' }}">
                    {{ $participant->has_spoken ? 'Yes' : 'No' }}
                </span>
            </p>
        </div>
    </div>

    <a href="{{ route('participants.index', $meeting) }}" class="btn btn-secondary mt-3">Back</a>
    <a href="{{ route('participants.edit', [$meeting, $participant]) }}" class="btn btn-warning mt-3">Edit</a>
</div>
@endsection
