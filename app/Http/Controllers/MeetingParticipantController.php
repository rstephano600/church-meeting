<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingParticipant;
use App\Models\User;
use Illuminate\Http\Request;

class MeetingParticipantController extends Controller
{
    /**
     * Display list of participants for a meeting.
     */
    public function index(Meeting $meeting)
    {
        $participants = $meeting->participants()->with('user')->get();
        return view('participants.index', compact('meeting', 'participants'));
    }

    /**
     * Show form to add a participant.
     */
    public function create(Meeting $meeting)
    {
        $users = User::all(); // later we can filter only members
        return view('participants.create', compact('meeting', 'users'));
    }

    /**
     * Store a new participant.
     */
    public function store(Request $request, Meeting $meeting)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        MeetingParticipant::create([
            'meeting_id' => $meeting->id,
            'user_id' => $request->user_id,
            'has_spoken' => false,
        ]);

        return redirect()->route('participants.index', $meeting)
                         ->with('success', 'Participant added.');
    }

    /**
     * Edit a participant (e.g., mark spoken status).
     */
    public function edit(Meeting $meeting, MeetingParticipant $participant)
    {
        return view('participants.edit', compact('meeting', 'participant'));
    }

    /**
     * Update a participant.
     */
    public function update(Request $request, Meeting $meeting, MeetingParticipant $participant)
    {
        $request->validate([
            'has_spoken' => 'boolean',
        ]);

        $participant->update([
            'has_spoken' => $request->has_spoken ?? false,
        ]);

        return redirect()->route('participants.index', $meeting)
                         ->with('success', 'Participant updated.');
    }

    public function join(Meeting $meeting)
{
    $user = auth()->user();

    // Check if already participant
    if ($meeting->participants()->where('user_id', $user->id)->exists()) {
        return redirect()->back()->with('info', 'You have already joined this meeting.');
    }

    // Add user as participant
    $meeting->participants()->create([
        'user_id' => $user->id,
        'has_spoken' => false,
    ]);

    return redirect()->back()->with('success', 'You joined the meeting successfully!');
}


    /**
     * Remove a participant.
     */
    public function destroy(Meeting $meeting, MeetingParticipant $participant)
    {
        $participant->delete();
        return redirect()->route('participants.index', $meeting)
                         ->with('success', 'Participant removed.');
    }
}
