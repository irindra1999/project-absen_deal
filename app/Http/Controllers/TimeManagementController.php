<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeManagement;

class TimeManagementController extends Controller
{
    public function index()
    {
        $times = TimeManagement::all();
        return view('admin.time-management.index', compact('times'));
    }

    public function create()
    {
        return view('admin.time-management.create');
    }

    public function store(Request $request)
    {
    $request->validate([
        'judul' => 'required|string|max:255',
        'waktu_mulai' => 'required|date_format:H:i:s',
        'waktu_selesai' => 'required|date_format:H:i:s',
    ]);

        TimeManagement::create($request->all());

        return redirect()->route('admin.time-management.index')->with('success', 'Data waktu berhasil ditambahkan.');
    }

public function edit($id)
{
    $timeManagement = TimeManagement::findOrFail($id);
    return view('admin.time-management.edit', compact('timeManagement'));
}


public function update(Request $request, $id)
{
    $timeManagement = TimeManagement::findOrFail($id);

    $timeManagement->update([
        'judul'         => $request->judul,
        'waktu_mulai'   => $request->waktu_mulai,
        'waktu_selesai' => $request->waktu_selesai,
    ]);

    return redirect()->route('admin.time-management.index')->with('success', 'Data berhasil diperbarui.');
}


public function destroy($id)
{
    $time = TimeManagement::findOrFail($id);
    $time->delete();

    return redirect()->route('admin.time-management.index')
                     ->with('success', 'Data berhasil dihapus');
}

}
