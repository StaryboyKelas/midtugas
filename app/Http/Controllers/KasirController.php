<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KasirController extends Controller
{
    public function index()
    {
        $data = User::where('role', 'kasir')->latest()->get();
        return view('kasir.index', compact('data'));
    }

    public function create()
    {
        return view('kasir.form', ['kasir' => new User(), 'aksi' => 'Tambah']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'kasir',
        ]);
        return redirect()->route('admin.kasir.index')->with('success', 'Akun kasir berhasil dibuat.');
    }

    public function edit(User $kasir)
    {
        abort_unless($kasir->role === 'kasir', 404);
        return view('kasir.form', ['kasir' => $kasir, 'aksi' => 'Edit']);
    }

    public function update(Request $request, User $kasir)
    {
        abort_unless($kasir->role === 'kasir', 404);
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($kasir->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);
        $kasir->name = $request->name;
        $kasir->email = $request->email;
        if ($request->filled('password')) {
            $kasir->password = Hash::make($request->password);
        }
        $kasir->save();
        return redirect()->route('admin.kasir.index')->with('success', 'Akun kasir berhasil diperbarui.');
    }

    public function destroy(User $kasir)
    {
        abort_unless($kasir->role === 'kasir', 404);
        if ((int) session('user_id') === (int) $kasir->id) {
            return back()->with('error', 'Akun yang sedang digunakan tidak bisa dihapus.');
        }
        $kasir->delete();
        return back()->with('success', 'Akun kasir berhasil dihapus.');
    }
}
