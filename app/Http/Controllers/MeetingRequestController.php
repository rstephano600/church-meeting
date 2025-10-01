<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingRequestController extends Controller
{
    public function raiseHand(Meeting $meeting)
    {
        $user = Auth::user();

        // Prevent duplicate requests
        $exists = MeetingRequest::where('meeting_id', $meeting->id)
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'You already requested to speak.');
        }

        MeetingRequest::create([
            'meeting_id' => $meeting->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'You raised your hand. Waiting for approval.');
    }

public function index(Request $request)
{
    // Fetch all meetings so admin/secretary can select one
    $meetings = \App\Models\Meeting::latest()->get();

    $selectedMeetingId = $request->meeting_id;

    $requests = collect(); // default empty

    if ($selectedMeetingId) {
        $requests = \App\Models\MeetingRequest::with(['user', 'meeting'])
            ->where('meeting_id', $selectedMeetingId)
            ->latest()
            ->get();
    }

    return view('meetings.requests.index', compact('meetings', 'requests', 'selectedMeetingId'));
}


    public function approve(MeetingRequest $request)
    {
        $request->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Request approved.');
    }

    public function reject(MeetingRequest $request)
    {
        $request->update(['status' => 'rejected']);

        return redirect()->back()->with('info', 'Request rejected.');
    }

}
