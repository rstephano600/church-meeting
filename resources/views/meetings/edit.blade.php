@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Meeting</h2>

    <form action="{{ route('meetings.update', $meeting->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Meeting Title</label>
            <input type="text" name="title" value="{{ $meeting->title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="datetime-local" name="start_time" value="{{ $meeting->start_time }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="datetime-local" name="end_time" value="{{ $meeting->end_time }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="upcoming" {{ $meeting->status == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                <option value="ongoing" {{ $meeting->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                <option value="ended" {{ $meeting->status == 'ended' ? 'selected' : '' }}>Ended</option>
                <option value="cancelled" {{ $meeting->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <h4>Agendas</h4>
        <div id="agenda-list">
            @foreach($meeting->agendas as $agenda)
                <div class="mb-2 d-flex align-items-center">
                    <input type="hidden" name="agendas[{{ $loop->index }}][id]" value="{{ $agenda->id }}">
                    <input type="text" name="agendas[{{ $loop->index }}][agenda]" value="{{ $agenda->agenda }}" class="form-control me-2" required>
                    <input type="checkbox" name="delete_agendas[]" value="{{ $agenda->id }}"> Remove
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-sm btn-secondary" onclick="addAgenda()">+ Add Another Agenda</button>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Update Meeting</button>
        </div>
    </form>
</div>

<script>
let agendaCount = {{ $meeting->agendas->count() }};
function addAgenda() {
    let agendaList = document.getElementById('agenda-list');
    let div = document.createElement('div');
    div.classList.add('mb-2');
    div.innerHTML = `
        <input type="hidden" name="agendas[${agendaCount}][id]" value="">
        <input type="text" name="agendas[${agendaCount}][agenda]" class="form-control" placeholder="Enter agenda item" required>
    `;
    agendaList.appendChild(div);
    agendaCount++;
}
</script>
@endsection
