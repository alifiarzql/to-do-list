@extends('layouts.app')

@section('content')
<h2>Edit Tugas</h2>
<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ $task->title }}" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" required>{{ $task->description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Prioritas</label>
        <select name="priority" class="form-control" required>
            <option {{ $task->priority == 'Sangat Penting' ? 'selected' : '' }}>Sangat Penting</option>
            <option {{ $task->priority == 'Penting' ? 'selected' : '' }}>Penting</option>
            <option {{ $task->priority == 'Kurang Penting' ? 'selected' : '' }}>Kurang Penting</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Tanggal Tenggat</label>
        <input type="date" name="due_date" class="form-control" value="{{ $task->due_date }}" required>
    </div>
    <div class="mb-3">
        <label>Ditugaskan Kepada</label>
        <input type="text" name="assigned_to" class="form-control" value="{{ $task->assigned_to }}" required>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="is_completed" class="form-check-input" id="is_completed" {{ $task->is_completed ? 'checked' : '' }}>
        <label class="form-check-label" for="is_completed">Tandai sebagai selesai</label>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
