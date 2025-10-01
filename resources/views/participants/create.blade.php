@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Participant to {{ $meeting->title }}</h2>

    <form action="{{ route('participants.store', $meeting) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="user_id" class="form-label">Select User</label>
            <select name="user_id" id="user_id" class="form-control" required>
                <option value="">-- Choose User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Add</button>
        <a href="{{ route('participants.index', $meeting) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
