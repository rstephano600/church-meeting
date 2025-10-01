@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Welcome, {{ auth()->user()->name }} 🎉</h2>
    <p>You are logged in as <strong>{{ auth()->user()->role }}</strong>.</p>

    @if(auth()->user()->role == 'admin')
        <p>🔑 You have Admin access.</p>
    @elseif(auth()->user()->role == 'chairperson')
        <p>👔 You are the Chairperson.</p>
    @elseif(auth()->user()->role == 'secretary')
        <p>📑 You are the Secretary.</p>
    @else
        <p>🙋 You are a Member.</p>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <h4>Available Meetings to Join</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Meeting</th>
                <th>Status</th>
                <th>Start</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($meetings as $meeting)
                <tr>
                    <td>{{ $meeting->title }}</td>
                    <td>{{ ucfirst($meeting->status) }}</td>
                    <td>{{ $meeting->start_time?->format('M j, Y H:i') ?? '-' }}</td>
                    <td>
                        <form action="{{ route('meetings.join', $meeting) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">Join Meeting</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No meetings available to join right now.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
