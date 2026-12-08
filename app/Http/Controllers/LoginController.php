<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Menampilkan halaman login.
    public function index()
    {
        // Jika sudah login, arahkan sesuai role.
        if (session('login')) {
            return $this->redirectByRole(session('role'));
        }

        return view('auth.login');
    }

    // Memeriksa email dan password dari database.
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Mengambil akun berdasarkan email.
        $user = User::where('email', $request->email)->first();

        // Memastikan akun ditemukan dan password cocok.
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        }

        // Hanya role admin dan kasir yang boleh masuk.
        if (!in_array($user->role, ['admin', 'kasir'])) {
            return back()->with('error', 'Role akun tidak dikenali.');
        }

        // Membuat session baru setelah login berhasil.
        $request->session()->regenerate();
        session([
            'login' => true,
            'user_id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return $this->redirectByRole($user->role);
    }

    // Menghapus session ketika pengguna logout.
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu berhasil logout.');
    }

    // Mengarahkan pengguna ke dashboard berdasarkan role.
    private function redirectByRole($role)
    {
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        return redirect()->route('login');
    }
}
