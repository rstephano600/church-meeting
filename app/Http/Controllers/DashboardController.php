<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
{
    $user = auth()->user();

    switch ($user->role) {
case 'admin':
case 'chairperson':
case 'secretary':
    $meetings = Meeting::with('participants.user')->latest()->get();
    $requests = \App\Models\MeetingRequest::with(['user','meeting'])
                ->latest()->get();

    return view('dashboards.admin', compact('meetings','requests'));
            

        default: // Normal user/member
            $meetings = Meeting::whereIn('status', ['upcoming', 'ongoing'])
                ->whereDoesntHave('participants', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->get();

            $myMeetings = Meeting::whereHas('participants', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->whereIn('status', ['upcoming', 'ongoing'])
                ->with(['participants', 'agendas'])
                ->get();

            return view('dashboards.user', compact('meetings', 'myMeetings'));
    }
}



}
