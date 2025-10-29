<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Hanya tampilkan todo milik user yang login
        $todos = Todo::where('user_id', auth()->id())->latest()->get();
        return view('dashboard.index', compact('todos'));
    }

    public function create()
    {
        return view('dashboard.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        Todo::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'is_done' => false,
            'status' => 'pending', // ✅ default aman
        ]);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $todo = Todo::findOrFail($id);
        return view('dashboard.edit', compact('todo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        $todo = Todo::findOrFail($id);

        $todo->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'is_done' => $request->has('is_done'),
            'status' => $request->has('is_done') ? 'completed' : 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Todo::destroy($id);
        return redirect()->route('dashboard')->with('success', 'Tugas dihapus!');
    }
}
