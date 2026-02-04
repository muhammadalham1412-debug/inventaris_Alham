<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // pastikan ini ada
    protected $table = 'peminjamans'; // memaksa nama tabel plural

    protected $fillable = [
        'nama_peminjam',
        'jumlah_peminjaman',
        'tanggal_peminjaman',
        'keterangan',
        'barang_id'
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}