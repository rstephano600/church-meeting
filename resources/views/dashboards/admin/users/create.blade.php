@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Create New User</h2>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="mb-3"><label>Fullname:</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="mb-3"><label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3"><label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3"><label>Role:</label>
            <select name="role" class="form-control">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Create</button>
    </form>
</div>
@endsection
