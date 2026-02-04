<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Barang_masuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // ================= GENERATE KODE OTOMATIS =================
    private function generateKodeBarang()
    {
        $lastBarang = Barang::orderBy('id', 'desc')->first();

        if (!$lastBarang) {
            $number = 1;
        } else {
            $lastNumber = (int) substr($lastBarang->kode_barang, 4);
            $number = $lastNumber + 1;
        }

        return 'BRG-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    // ================= INDEX =================
    public function index()
    {
        $barangs = Barang::latest()->get();
        return view('barang.index', compact('barangs'));
    }

    // ================= CREATE =================
    public function create()
    {
        return view('barang.create');
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {

            $barang = Barang::create([
                'kode_barang' => $this->generateKodeBarang(),
                'nama_barang' => $request->nama_barang,
                'stok' => $request->stok,
            ]);

            Barang_masuk::create([
                'barang_id' => $barang->id,
                'merek' => 'Stok Awal',
                'jumlah' => $request->stok,
                'keterangan' => 'Input awal barang',
                'tanggal_masuk' => now(),
            ]);
        });

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan & tercatat di barang masuk.');
    }

    // ================= SHOW =================
    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    // ================= EDIT =================
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    // ================= UPDATE =================
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $barang) {

            $stokLama = $barang->stok;
            $stokBaru = $request->stok;

            $barang->update([
                'nama_barang' => $request->nama_barang,
                'stok' => $stokBaru,
            ]);

            if ($stokBaru > $stokLama) {
                $selisih = $stokBaru - $stokLama;

                Barang_masuk::create([
                    'barang_id' => $barang->id,
                    'merek' => 'Penambahan Stok',
                    'jumlah' => $selisih,
                    'keterangan' => 'Penambahan stok dari edit barang',
                    'tanggal_masuk' => now(),
                ]);
            }
        });

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate & mutasi stok tercatat.');
    }

    // ================= DELETE =================
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}