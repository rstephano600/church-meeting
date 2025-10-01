<?php



Route::get('/', function () {
    return view('tamplates.index');
});

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

// Register
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


use Illuminate\Support\Facades\Password;

// Show reset form request
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// Handle email send
Route::post('/forgot-password', function (Illuminate\Http\Request $request) {
    $request->validate(['email' => 'required|email']);
    $status = Password::sendResetLink($request->only('email'));
    return $status === Password::RESET_LINK_SENT
                ? back()->with(['status' => __($status)])
                : back()->withErrors(['email' => __($status)]);
})->name('password.email');

// Show reset form
Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');

// Handle reset
Route::post('/reset-password', function (Illuminate\Http\Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => bcrypt($password)
            ])->save();
        }
    );

    return $status === Password::PASSWORD_RESET
                ? redirect()->route('login')->with('status', __($status))
                : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');

// Example Dashboard (protected)
// routes/web.php
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MeetingParticipantController;

Route::middleware('auth')->group(function () {
    Route::resource('meetings', MeetingController::class);

    Route::post('/meetings/{meeting}/start', [MeetingController::class, 'start'])->name('meetings.start');
    Route::post('/meetings/{meeting}/end', [MeetingController::class, 'end'])->name('meetings.end');
    Route::post('/meetings/{meeting}/agenda', [MeetingController::class, 'addAgenda'])->name('meetings.addAgenda');
    Route::post('/agenda/{agenda}/mark', [MeetingController::class, 'markAgenda'])->name('agenda.mark');
});
Route::prefix('meetings/{meeting}')->group(function () {
    Route::resource('participants', MeetingParticipantController::class);
});
// routes/web.php

Route::post('/meetings/{meeting}/join', [MeetingParticipantController::class, 'join'])
    ->name('meetings.join')
    ->middleware('auth');

use App\Http\Controllers\MeetingRequestController;

Route::post('/meetings/{meeting}/raise-hand', [MeetingRequestController::class, 'raiseHand'])
    ->name('meetings.raiseHand')
    ->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::get('/meeting-requests', [MeetingRequestController::class, 'index'])
        ->name('meetingRequests.index');

    Route::post('/meeting-requests/{request}/approve', [MeetingRequestController::class, 'approve'])
        ->name('meetingRequests.approve');

    Route::post('/meeting-requests/{request}/reject', [MeetingRequestController::class, 'reject'])
        ->name('meetingRequests.reject');


});

use App\Http\Controllers\MeetingRecordController;
use App\Http\Controllers\UsersController;

Route::middleware(['auth'])->group(function () {
    Route::post('/meetings/{meeting}/records', [MeetingRecordController::class, 'store'])
        ->name('meetingRecords.store');

    Route::delete('/meeting-records/{record}', [MeetingRecordController::class, 'destroy'])
        ->name('meetingRecords.destroy');
});
Route::resource('users', UsersController::class)->middleware(['auth']);
use App\Http\Controllers\ProfileController;



Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // 🔹 New routes for password change
    Route::get('/profile/change-password', [ProfileController::class, 'changePasswordForm'])->name('profile.change-password');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password.update');
});

