@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New User</h2>

    <a href="{{ route('users.index') }}" class="btn btn-secondary mb-3">← Back to Users</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following issues:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Church Name</label>
            <input type="text" name="church_name" class="form-control" value="{{ old('church_name') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">-- Select Role --</option>
                <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                <option value="secretary" {{ old('role')=='secretary' ? 'selected' : '' }}>Secretary</option>
                <option value="chairperson" {{ old('role')=='chairperson' ? 'selected' : '' }}>Chairperson</option>
                <option value="member" {{ old('role')=='member' ? 'selected' : '' }}>Member</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Profile (optional)</label>
            <textarea name="profile" class="form-control" rows="3">{{ old('profile') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save User</button>
    </form>
</div>
@endsection
