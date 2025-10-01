@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Change Password</h2>
    <form action="{{ route('profile.change-password.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-success" type="submit">Update Password</button>
    </form>
</div>
@endsection
