<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang_masuk extends Model
{
    protected $table = 'barang_masuks'; // WAJIB karena nama model tidak standar

    protected $fillable = [
        'barang_id',
        'merek',
        'jumlah',
        'keterangan',
        'tanggal_masuk',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'jumlah' => 'integer',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}