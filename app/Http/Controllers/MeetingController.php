<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\User;
use App\Models\MeetingAgenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingController extends Controller
{
    // List meetings
    public function index()
    {
        $meetings = Meeting::with('creator')->latest()->paginate(10);
        return view('meetings.index', compact('meetings'));
    }

    // Show create form
    public function create()
    {
        return view('meetings.create');
    }

    // Store new meeting
public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'start_time' => 'nullable|date',
        'end_time' => 'nullable|date|after_or_equal:start_time',
        'status' => 'required|in:upcoming,ongoing,ended,cancelled',
        'agendas' => 'required|array|min:1',
        'agendas.*' => 'required|string|max:255',
    ]);

    // Create the meeting
    $meeting = Meeting::create([
        'title' => $request->title,
        'created_by' => auth()->id(),
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
        'status' => $request->status,
    ]);

    // Insert agendas
    foreach ($request->agendas as $agenda) {
        $meeting->agendas()->create([
            'agenda' => $agenda,
        ]);
    }

    return redirect()->route('meetings.index')->with('success', 'Meeting created successfully with agendas.');
}


    // Show meeting details + agendas
public function show(Meeting $meeting)
{
    $meeting->load(['creator', 'agendas', 'participants.user']);

    $users = User::all(); // you may filter based on church, role, etc.

    return view('meetings.show', compact('meeting', 'users'));
}


    // Edit form
public function edit(Meeting $meeting)
{
    $meeting->load('agendas'); // load agendas

    return view('meetings.edit', compact('meeting'));
}


    public function update(Request $request, Meeting $meeting)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'start_time' => 'nullable|date',
        'end_time' => 'nullable|date|after_or_equal:start_time',
        'status' => 'required|in:upcoming,ongoing,ended,cancelled',
        'agendas' => 'array',
        'agendas.*.id' => 'nullable|exists:meeting_agendas,id',
        'agendas.*.agenda' => 'required|string|max:255',
        'delete_agendas' => 'array',
        'delete_agendas.*' => 'exists:meeting_agendas,id',
    ]);

    // Update meeting details
    $meeting->update([
        'title' => $request->title,
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
        'status' => $request->status,
    ]);

    // Delete selected agendas
    if ($request->has('delete_agendas')) {
        \App\Models\MeetingAgenda::whereIn('id', $request->delete_agendas)->delete();
    }

    // Update or create agendas
    if ($request->has('agendas')) {
        foreach ($request->agendas as $agendaData) {
            if (!empty($agendaData['id'])) {
                // Update existing
                $agenda = \App\Models\MeetingAgenda::find($agendaData['id']);
                $agenda->update(['agenda' => $agendaData['agenda']]);
            } else {
                // Create new
                $meeting->agendas()->create([
                    'agenda' => $agendaData['agenda'],
                ]);
            }
        }
    }

    return redirect()->route('meetings.index')->with('success', 'Meeting updated successfully.');
}

    // Delete meeting
    public function destroy(Meeting $meeting)
    {
        $meeting->delete();
        return redirect()->route('meetings.index')->with('success', 'Meeting deleted successfully.');
    }

    // Start meeting
    public function start(Meeting $meeting)
    {
        $meeting->update([
            'status' => 'ongoing',
            'start_time' => now(),
        ]);
        return back()->with('success', 'Meeting started.');
    }

    // End meeting
    public function end(Meeting $meeting)
    {
        $meeting->update([
            'status' => 'ended',
            'end_time' => now(),
        ]);
        return back()->with('success', 'Meeting ended.');
    }

    // Add agenda
    public function addAgenda(Request $request, Meeting $meeting)
    {
        $request->validate([
            'agenda' => 'required|string|max:255',
        ]);

        $meeting->agendas()->create([
            'agenda' => $request->agenda,
        ]);

        return back()->with('success', 'Agenda added successfully.');
    }

    // Mark agenda as discussed
    public function markAgenda(MeetingAgenda $agenda)
    {
        $agenda->update(['status' => 'discussed']);
        return back()->with('success', 'Agenda marked as discussed.');
    }
}
