@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Participant ({{ $participant->user->name }})</h2>

    <form action="{{ route('participants.update', [$meeting, $participant]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="has_spoken" class="form-label">Has Spoken?</label>
            <select name="has_spoken" id="has_spoken" class="form-control">
                <option value="0" {{ !$participant->has_spoken ? 'selected' : '' }}>No</option>
                <option value="1" {{ $participant->has_spoken ? 'selected' : '' }}>Yes</option>
            </select>
            @error('has_spoken') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('participants.index', $meeting) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
