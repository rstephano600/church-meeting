@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Meeting</h2>

    <form action="{{ route('meetings.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Meeting Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="datetime-local" name="start_time" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="datetime-local" name="end_time" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="upcoming" selected>Upcoming</option>
                <option value="ongoing">Ongoing</option>
                <option value="ended">Ended</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <h4>Agendas</h4>
        <div id="agenda-list">
            <div class="mb-2">
                <input type="text" name="agendas[]" class="form-control" placeholder="Enter agenda item" required>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-secondary" onclick="addAgenda()">+ Add Another Agenda</button>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Create Meeting</button>
        </div>
    </form>
</div>

<script>
function addAgenda() {
    let agendaList = document.getElementById('agenda-list');
    let input = document.createElement('div');
    input.classList.add('mb-2');
    input.innerHTML = '<input type="text" name="agendas[]" class="form-control" placeholder="Enter agenda item" required>';
    agendaList.appendChild(input);
}
</script>
@endsection
