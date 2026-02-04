@extends('layouts.sneat') {{-- atau layout master kamu --}}

@section('content')
<div class="container">
    <h4>Edit Peminjaman</h4>

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="form-control" value="{{ old('nama_peminjam', $peminjaman->nama_peminjam) }}" required>
        </div>

        <div class="mb-3">
            <label>Barang</label>
            <select name="barang_id" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barangs as $barang)
                    <option value="{{ $barang->id }}" @if($barang->id == $peminjaman->barang_id) selected @endif>
                        {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah Peminjaman</label>
            <input type="number" name="jumlah_peminjaman" class="form-control" value="{{ old('jumlah_peminjaman', $peminjaman->jumlah_peminjaman) }}" min="1" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Peminjaman</label>
            <input type="date" name="tanggal_peminjaman" class="form-control" value="{{ old('tanggal_peminjaman', $peminjaman->tanggal_peminjaman->format('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="keterangan" class="form-control">{{ old('keterangan', $peminjaman->keterangan) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection