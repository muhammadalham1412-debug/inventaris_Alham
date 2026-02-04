<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'stok'
    ];
     
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($barang) {
            $last = self::orderBy('id', 'desc')->first();
            $number = $last ? intval(substr($last->kode_barang, 3)) + 1 : 1;
            $barang->kode_barang = 'BRG' . str_pad($number, 4, '0', STR_PAD_LEFT);
        });

    }
    // relasi
    public function barangMasuks()
    {
        return $this->hasMany(Barang_masuk::class);
    }

    public function barangKeluars()
    {
        return $this->hasMany(Barang_keluar::class);
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function pengembalians()
    {
        return $this->hasMany(Pengembalian::class);
    }
}