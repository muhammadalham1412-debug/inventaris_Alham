<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\Barang_masuk;
use App\Models\Barang_keluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('barang')->get();
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah_peminjaman' => 'required|integer|min:1',
            'tanggal_peminjaman' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {

            $barang = Barang::findOrFail($request->barang_id);

            if ($request->jumlah_peminjaman > $barang->stok) {
                throw new \Exception('Stok barang tidak cukup!');
            }

            // Kurangi stok
            $barang->decrement('stok', $request->jumlah_peminjaman);

            // Simpan peminjaman
            $peminjaman = Peminjaman::create($request->all());

            // Catat ke barang_keluar
            Barang_keluar::create([
                'barang_id' => $barang->id,
                'merek' => 'Peminjaman',
                'jumlah' => $request->jumlah_peminjaman,
                'keterangan' => 'Dipinjam oleh ' . $request->nama_peminjam,
                'tanggal_keluar' => now(),
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil & tercatat di barang keluar.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah_peminjaman' => 'required|integer|min:1',
            'tanggal_peminjaman' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $peminjaman) {

            $barang = Barang::findOrFail($request->barang_id);

            $jumlahLama = $peminjaman->jumlah_peminjaman;
            $jumlahBaru = $request->jumlah_peminjaman;

            $selisih = $jumlahBaru - $jumlahLama;

            // Jika nambah pinjam
            if ($selisih > 0) {
                if ($selisih > $barang->stok) {
                    throw new \Exception('Stok tidak cukup untuk penambahan!');
                }

                $barang->decrement('stok', $selisih);

                Barang_keluar::create([
                    'barang_id' => $barang->id,
                    'merek' => 'Edit Penambahan Pinjam',
                    'jumlah' => $selisih,
                    'keterangan' => 'Penambahan pinjam oleh ' . $request->nama_peminjam,
                    'tanggal_keluar' => now(),
                ]);
            }

            // Jika ngurangin pinjam (dikembalikan sebagian)
            if ($selisih < 0) {
                $barang->increment('stok', abs($selisih));

                Barang_masuk::create([
                    'barang_id' => $barang->id,
                    'merek' => 'Edit Pengurangan Pinjam',
                    'jumlah' => abs($selisih),
                    'keterangan' => 'Pengembalian sebagian oleh ' . $request->nama_peminjam,
                    'tanggal_masuk' => now(),
                ]);
            }

            $peminjaman->update($request->all());
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil diupdate & histori tercatat.');
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {

            $barang = $peminjaman->barang;

            // Kembalikan stok
            $barang->increment('stok', $peminjaman->jumlah_peminjaman);

            // Catat ke barang_masuk (pengembalian)
            Barang_masuk::create([
                'barang_id' => $barang->id,
                'merek' => 'Pengembalian Peminjaman',
                'jumlah' => $peminjaman->jumlah_peminjaman,
                'keterangan' => 'Dikembalikan oleh ' . $peminjaman->nama_peminjam,
                'tanggal_masuk' => now(),
            ]);

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman dihapus & stok kembali.');
    }
}