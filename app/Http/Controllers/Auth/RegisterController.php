<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'church_name' => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'username'    => 'required|string|max:50|unique:users',
            'email'       => 'required|string|email|max:255|unique:users',
            'phone'       => 'nullable|string|max:20',
            'password'    => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'        => $request->name,
            'church_name' => $request->church_name,
            'location'    => $request->location,
            'username'    => $request->username,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'password'    => Hash::make($request->password),
            'role'        => 'member',
            'profile'     => 'default_profile.png',
        ]);

        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }
}
