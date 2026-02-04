<?php

namespace App\Http\Controllers;

use App\Models\Barang_masuk;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $data = Barang_masuk::with('barang')->latest()->get();
        return view('barang-masuk.index', compact('data'));
    }

      public function show($id)
    {
        $data = Barang_masuk::with('barang')->findOrFail($id);
        return view('barang-masuk.show', compact('data'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('barang-masuk.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'merek' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Tambahkan stok barang
        $barang->increment('stok', $request->jumlah);

        // Simpan data barang masuk
        Barang_masuk::create($request->all());

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil ditambahkan dan stok diperbarui.');
    }

    public function edit($id)
    {
        $data = Barang_masuk::findOrFail($id);
        $barangs = Barang::all();

        return view('barang-masuk.edit', compact('data', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required',
            'merek' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        $barangMasuk = Barang_masuk::findOrFail($id);
        $barang = Barang::findOrFail($request->barang_id);

        // Hitung selisih jumlah lama vs baru
        $selisih = $request->jumlah - $barangMasuk->jumlah;

        if ($selisih > 0) {
            $barang->increment('stok', $selisih);
        } elseif ($selisih < 0) {
            $barang->decrement('stok', abs($selisih));
        }

        // Update data barang masuk
        $barangMasuk->update($request->all());

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil diupdate dan stok disesuaikan.');
    }

    public function destroy($id)
    {
        $barangMasuk = Barang_masuk::findOrFail($id);
        $barang = $barangMasuk->barang;

        // Kurangi stok sesuai jumlah yang dihapus
        $barang->decrement('stok', $barangMasuk->jumlah);

        // Hapus data barang masuk
        $barangMasuk->delete();

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil dihapus dan stok dikurangi.');
    }
}