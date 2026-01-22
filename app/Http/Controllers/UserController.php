<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:guru,staff',
            'nip' => 'nullable|string|max:20|unique:users',
            'nuptk' => 'nullable|string|max:20|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        // Validasi bahwa minimal salah satu dari NIP atau NUPTK harus diisi
        if (!$request->nip && !$request->nuptk) {
            return back()->withErrors(['nip' => 'NIP atau NUPTK harus diisi minimal salah satu.'])->withInput();
        }

        User::create([
            'name' => $request->name,
            'role' => $request->role,
            'nip' => $request->nip,
            'nuptk' => $request->nuptk,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'plain_password' => $request->password,
            'status' => 'aktif' // Langsung aktif karena dibuat oleh admin
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Data guru/staff berhasil ditambahkan dengan email dan password yang telah ditetapkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'nullable|string|min:6',
        ]);

        $user = User::findOrFail($id);
        
        $data = $request->only('name', 'email');
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
            $data['plain_password'] = $request->password; // Menyimpan password dalam bentuk plaintext untuk ditampilkan di tabel
        }
        
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna dihapus.');
    }

    
}
