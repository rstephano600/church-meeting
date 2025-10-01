<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'church_name'=> 'nullable|string|max:255',
            'location'   => 'nullable|string|max:255',
            'username'   => 'required|string|max:50|unique:users',
            'email'      => 'required|email|unique:users',
            'phone'      => 'nullable|string|max:20',
            'password'   => 'required|string|min:6|confirmed',
            'role'       => 'required|string|in:admin,secretary,chairperson,member',
            'profile'    => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show a single user.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Edit form.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'church_name'=> 'nullable|string|max:255',
            'location'   => 'nullable|string|max:255',
            'username'   => ['required','string','max:50', Rule::unique('users')->ignore($user->id)],
            'email'      => ['required','email', Rule::unique('users')->ignore($user->id)],
            'phone'      => 'nullable|string|max:20',
            'password'   => 'nullable|string|min:6|confirmed',
            'role'       => 'required|string|in:admin,secretary,chairperson,member',
            'profile'    => 'nullable|string',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Delete user.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
