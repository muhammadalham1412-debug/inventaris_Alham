<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang_keluar extends Model
{
    protected $table = 'barang_keluars';

    protected $fillable = [
        'barang_id',
        'merek',
        'jumlah',
        'keterangan',
        'tanggal_keluar'
    ];

    protected $casts = [
        'tanggal_keluar' => 'date'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}