@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Profile</h2>
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Church Name</label>
            <input type="text" name="church_name" value="{{ old('church_name', $user->church_name) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" value="{{ old('location', $user->location) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Profile Image</label>
            <input type="file" name="profile" class="form-control">
        </div>
        <div class="mb-3">
            <label>Password (leave blank if not changing)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        <button class="btn btn-success" type="submit">Update Profile</button>
    </form>
</div>
@endsection
