<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Barang;
use App\Models\Barang_masuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index()
    {
        $data = Pengembalian::with('barang')->latest()->get();
        return view('pengembalian.index', compact('data'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('pengembalian.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_pengembalian' => 'required|string|max:255',
            'jumlah_pengembalian' => 'required|integer|min:1',
            'tanggal_pengembalian' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request) {

            // 1️⃣ Simpan pengembalian
            $pengembalian = Pengembalian::create($request->all());

            // 2️⃣ Tambah stok barang
            $barang = Barang::findOrFail($request->barang_id);
            $barang->increment('stok', $request->jumlah_pengembalian);

            // 3️⃣ Catat ke barang_masuk
            Barang_masuk::create([
                'barang_id' => $barang->id,
                'merek' => 'Pengembalian Barang',
                'jumlah' => $request->jumlah_pengembalian,
                'keterangan' => 'Pengembalian oleh ' . $request->nama_pengembalian,
                'tanggal_masuk' => now(),
            ]);
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian berhasil & tercatat di barang masuk.');
    }

    public function edit(Pengembalian $pengembalian)
    {
        $barangs = Barang::all();
        return view('pengembalian.edit', compact('pengembalian', 'barangs'));
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_pengembalian' => 'required|string|max:255',
            'jumlah_pengembalian' => 'required|integer|min:1',
            'tanggal_pengembalian' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request, $pengembalian) {

            $barangLama = Barang::findOrFail($pengembalian->barang_id);
            $barangBaru = Barang::findOrFail($request->barang_id);

            $jumlahLama = $pengembalian->jumlah_pengembalian;
            $jumlahBaru = $request->jumlah_pengembalian;

            // Kembalikan stok lama dulu
            $barangLama->decrement('stok', $jumlahLama);

            // Tambah stok baru
            $barangBaru->increment('stok', $jumlahBaru);

            // Catat histori perubahan ke barang_masuk
            Barang_masuk::create([
                'barang_id' => $barangBaru->id,
                'merek' => 'Edit Pengembalian',
                'jumlah' => $jumlahBaru,
                'keterangan' => 'Perubahan pengembalian oleh ' . $request->nama_pengembalian,
                'tanggal_masuk' => now(),
            ]);

            $pengembalian->update($request->all());
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian diupdate & histori tercatat.');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        DB::transaction(function() use ($pengembalian) {

            $barang = Barang::findOrFail($pengembalian->barang_id);

            // Kurangi stok karena data pengembalian dihapus
            $barang->decrement('stok', $pengembalian->jumlah_pengembalian);

            $pengembalian->delete();
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data pengembalian dihapus & stok disesuaikan.');
    }
    public function show(Pengembalian $pengembalian)
    {
        return view('pengembalian.show', compact('pengembalian'));
    }
}