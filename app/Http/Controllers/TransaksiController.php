<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    // Menampilkan katalog barang dan isi keranjang kasir.
    public function index()
    {
        $barangs = Barang::where('stok', '>', 0)->with('kategori')->orderBy('nama_barang')->get();
        $cart = session('cart', []);
        $cartItems = collect($cart)->map(function ($jumlah, $barangId) {
            $barang = Barang::find($barangId);
            if (!$barang) {
                return null;
            }

            return [
                'barang' => $barang,
                'jumlah' => (int) $jumlah,
                'subtotal' => (float) $barang->harga * (int) $jumlah,
            ];
        })->filter()->values();

        $total = $cartItems->sum('subtotal');

        return view('transaksi.index', compact('barangs', 'cartItems', 'total'));
    }

    // Menambahkan barang ke keranjang Session.
    public function add(Request $request, Barang $barang)
    {
        $request->validate(['jumlah' => ['required', 'integer', 'min:1']]);

        $cart = session('cart', []);
        $jumlahBaru = (int) ($cart[$barang->id] ?? 0) + (int) $request->jumlah;

        if ($jumlahBaru > $barang->stok) {
            return back()->with('error', 'Jumlah melebihi stok barang yang tersedia.');
        }

        $cart[$barang->id] = $jumlahBaru;
        session(['cart' => $cart]);

        return redirect()->route('kasir.transaksi.index')->with('success', 'Barang ditambahkan ke keranjang.');
    }

    // Mengubah jumlah barang di keranjang.
    public function updateCart(Request $request, Barang $barang)
    {
        $request->validate(['jumlah' => ['required', 'integer', 'min:1']]);

        if ((int) $request->jumlah > $barang->stok) {
            return back()->with('error', 'Jumlah melebihi stok barang yang tersedia.');
        }

        $cart = session('cart', []);
        if (array_key_exists($barang->id, $cart)) {
            $cart[$barang->id] = (int) $request->jumlah;
            session(['cart' => $cart]);
        }

        return redirect()->route('kasir.transaksi.index')->with('success', 'Jumlah barang diperbarui.');
    }

    // Menghapus satu barang dari keranjang.
    public function remove(Barang $barang)
    {
        $cart = session('cart', []);
        unset($cart[$barang->id]);
        session(['cart' => $cart]);

        return redirect()->route('kasir.transaksi.index')->with('success', 'Barang dihapus dari keranjang.');
    }

    // Menyimpan transaksi dan mengurangi stok secara bersamaan.
    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $request->validate(['bayar' => ['required', 'numeric', 'min:0']]);

        try {
            $transaksi = DB::transaction(function () use ($cart, $request) {
                $total = 0;
                $items = [];

                foreach ($cart as $barangId => $jumlah) {
                    $barang = Barang::whereKey($barangId)->lockForUpdate()->first();

                    if (!$barang) {
                        throw ValidationException::withMessages([
                            'cart' => 'Ada barang di keranjang yang sudah tidak tersedia.',
                        ]);
                    }

                    if ((int) $jumlah < 1 || (int) $jumlah > $barang->stok) {
                        throw ValidationException::withMessages([
                            'cart' => 'Stok ' . $barang->nama_barang . ' tidak mencukupi.',
                        ]);
                    }

                    $subtotal = (float) $barang->harga * (int) $jumlah;
                    $total += $subtotal;
                    $items[] = [
                        'barang' => $barang,
                        'jumlah' => (int) $jumlah,
                        'subtotal' => $subtotal,
                    ];
                }

                $bayar = (float) $request->bayar;
                if ($bayar < $total) {
                    throw ValidationException::withMessages([
                        'bayar' => 'Uang pembayaran kurang dari total belanja.',
                    ]);
                }

                $transaksi = Transaksi::create([
                    'kode_transaksi' => 'TRX-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                    'user_id' => session('user_id'),
                    'total' => $total,
                    'bayar' => $bayar,
                    'kembalian' => $bayar - $total,
                ]);

                foreach ($items as $item) {
                    $barang = $item['barang'];

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'barang_id' => $barang->id,
                        'nama_barang' => $barang->nama_barang,
                        'harga' => $barang->harga,
                        'jumlah' => $item['jumlah'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $barang->decrement('stok', $item['jumlah']);
                }

                return $transaksi;
            });
        } catch (ValidationException $e) {
            throw $e;
        }

        session()->forget('cart');

        return redirect()->route('kasir.transaksi.show', $transaksi)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    // Menampilkan riwayat transaksi milik kasir yang sedang login.
    public function history()
    {
        $data = Transaksi::where('user_id', session('user_id'))
            ->latest()
            ->get();

        return view('transaksi.riwayat', compact('data'));
    }

    // Menampilkan struk transaksi milik kasir yang sedang login.
    public function show(Transaksi $transaksi)
    {
        abort_unless((int) $transaksi->user_id === (int) session('user_id'), 403);

        $transaksi->load('details');

        return view('transaksi.struk', compact('transaksi'));
    }


    // Menampilkan seluruh transaksi dari semua kasir khusus Admin.
    public function adminHistory()
    {
        $data = Transaksi::with('kasir')->latest()->get();

        return view('transaksi.admin-riwayat', compact('data'));
    }

    // Menampilkan detail transaksi siapa pun khusus Admin.
    public function adminShow(Transaksi $transaksi)
    {
        $transaksi->load(['details', 'kasir']);

        return view('transaksi.admin-struk', compact('transaksi'));
    }
}
