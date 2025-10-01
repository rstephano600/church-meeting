@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit User</h2>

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

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Church Name</label>
            <input type="text" name="church_name" class="form-control" value="{{ old('church_name',$user->church_name) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location',$user->location) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="{{ old('username',$user->username) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">-- Select Role --</option>
                <option value="admin" {{ old('role',$user->role)=='admin' ? 'selected' : '' }}>Admin</option>
                <option value="secretary" {{ old('role',$user->role)=='secretary' ? 'selected' : '' }}>Secretary</option>
                <option value="chairperson" {{ old('role',$user->role)=='chairperson' ? 'selected' : '' }}>Chairperson</option>
                <option value="member" {{ old('role',$user->role)=='member' ? 'selected' : '' }}>Member</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Password (leave blank if unchanged)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Profile (optional)</label>
            <textarea name="profile" class="form-control" rows="3">{{ old('profile',$user->profile) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
</div>
@endsection
