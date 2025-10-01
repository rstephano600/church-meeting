@extends('layouts.auth-app')

@section('content')
<div class="container">
    <h2>Register</h2>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="church_name" placeholder="Church Name" required>
        <input type="text" name="location" placeholder="Location" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone">

        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>
</div>
@endsection
