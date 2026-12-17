@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<h1 class="mb-3">Edit Tugas</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('tasks.update', $task->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Tugas</label>
                <input type="text" id="name" name="name" value="{{ old('name', $task->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                    <option value="pending" @selected(old('status', $task->status) === 'pending')>pending</option>
                    <option value="completed" @selected(old('status', $task->status) === 'completed')>completed</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-solid theme-primary">Simpan</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline theme-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
