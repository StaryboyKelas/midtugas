<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $totalKasir = User::where('role', 'kasir')->count();
        return view('admin.dashboard', compact('totalBarang', 'totalKategori', 'totalKasir'));
    }

    public function kasir()
    {
        $totalBarang = Barang::count();
        return view('kasir.dashboard', compact('totalBarang'));
    }
}
