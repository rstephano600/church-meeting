<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingRecord;
use App\Models\User;
use Illuminate\Http\Request;

class MeetingRecordController extends Controller
{
    public function store(Request $request, Meeting $meeting)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'contribution' => 'required|string|max:5000',
        ]);

        MeetingRecord::create([
            'meeting_id'   => $meeting->id,
            'user_id'      => $request->user_id,
            'contribution' => $request->contribution,
        ]);

        return redirect()->route('meetings.show', $meeting)
            ->with('success', 'Contribution recorded successfully.');
    }

    public function destroy(MeetingRecord $record)
    {
        $record->delete();

        return redirect()->back()->with('info', 'Contribution deleted.');
    }
}
