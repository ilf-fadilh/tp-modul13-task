<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan halaman utama berisi form tambah dan daftar task
    public function index()
    {
        $tasks = Task::orderBy('id')->get();

        return view('index', ['tasks' => $tasks]);
    }

    // Menyimpan task baru ke database
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ], [
            'name.required'        => 'Nama tugas wajib diisi.',
            'name.max'             => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // Menampilkan form edit untuk task yang dipilih
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('edit', ['task' => $task]);
    }

    // Memperbarui task yang dipilih
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:pending,completed'],
        ], [
            'name.required'        => 'Nama tugas wajib diisi.',
            'name.max'             => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'status.required'      => 'Status wajib dipilih.',
            'status.in'            => 'Status harus pending atau completed.',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus task yang dipilih
    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
