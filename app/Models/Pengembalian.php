<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalians';

    protected $fillable = [
        'nama_pengembalian',
        'jumlah_pengembalian',
        'tanggal_pengembalian',
        'keterangan',
        'barang_id'
    ];

    protected $casts = [
        'tanggal_pengembalian' => 'date'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}