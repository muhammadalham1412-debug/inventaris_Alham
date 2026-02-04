<?php

namespace App\Http\Controllers;

use App\Models\Barang_keluar;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    // Tampilkan semua data barang keluar
    public function index()
    {
        $barangKeluars = Barang_keluar::with('barang')->get();
        return view('barang-keluar.index', compact('barangKeluars'));
    }

    // Tampilkan form tambah barang keluar
    public function create()
    {
        $barangs = Barang::all(); // ambil daftar barang
        return view('barang-keluar.create', compact('barangs'));
    }

    public function show(Barang_keluar $barangKeluar)
{
    return view('barang-keluar.show', compact('barangKeluar'));
} 

    // Simpan barang keluar baru
    public function store(Request $request)
{
    $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'merek' => 'required|string|max:255',
        'jumlah' => 'required|integer|min:1',
        'keterangan' => 'nullable|string',
        'tanggal_keluar' => 'required|date',
    ]);

    $barang = Barang::findOrFail($request->barang_id);

    if ($barang->stok < $request->jumlah) {
        return redirect()->back()->withErrors(['jumlah' => 'Stok barang tidak cukup!']);
    }

    // Kurangi stok
    $barang->decrement('stok', $request->jumlah);

    // Simpan data barang keluar
    Barang_keluar::create($request->all());

    return redirect()->route('barang-keluar.index')
        ->with('success', 'Data barang keluar berhasil ditambahkan dan stok diperbarui.');
}

public function update(Request $request, Barang_keluar $barangKeluar)
{
    $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'merek' => 'required|string|max:255',
        'jumlah' => 'required|integer|min:1',
        'keterangan' => 'nullable|string',
        'tanggal_keluar' => 'required|date',
    ]);

    $barang = Barang::findOrFail($request->barang_id);

    $selisih = $request->jumlah - $barangKeluar->jumlah;

    // Jika selisih > 0 → kurangi stok tambahan
    if ($selisih > 0 && $barang->stok < $selisih) {
        return redirect()->back()->withErrors(['jumlah' => 'Stok barang tidak cukup untuk penambahan jumlah baru!']);
    }

    if ($selisih > 0) {
        $barang->decrement('stok', $selisih);
    } elseif ($selisih < 0) {
        $barang->increment('stok', abs($selisih));
    }

    $barangKeluar->update($request->all());

    return redirect()->route('barang-keluar.index')
        ->with('success', 'Data barang keluar berhasil diperbarui dan stok disesuaikan.');
}

public function destroy(Barang_keluar $barangKeluar)
{
    $barang = $barangKeluar->barang;

    // Kembalikan stok barang
    $barang->increment('stok', $barangKeluar->jumlah);

    $barangKeluar->delete();

    return redirect()->route('barang-keluar.index')
        ->with('success', 'Data barang keluar berhasil dihapus dan stok dikembalikan.');
}
}