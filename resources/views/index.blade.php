@extends('layouts.app')

@section('title', 'To Do List')

@section('content')
<h1 class="mb-3">To Do List</h1>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6 class="mb-3">Tambah Tugas</h6>
        <form action="{{ route('tasks.store') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label small">Nama Tugas</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label small">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-solid theme-primary btn-sm">Tambah</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h6 class="mb-3">Daftar Tugas</h6>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Tugas</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td class="fw-semibold">{{ $task->name }}</td>
                            <td>{{ $task->description }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $task->status === 'completed' ? 'theme-success' : 'theme-warning' }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline theme-primary btn-sm">Edit</a>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline theme-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center fg-3 small">Belum ada tugas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
