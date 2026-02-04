@extends('layouts.sneat')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Barang Masuk /</span> Detail Barang Masuk
        </h4>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-header">Detail Peminjaman</h5>
                <div class="card-body">
                    <p><strong>Nama Peminjam:</strong> {{ $peminjaman->nama_peminjam }}</p>
                    <p><strong>Barang:</strong> {{ $peminjaman->barang->nama_barang }}</p>
                    <p><strong>Jumlah:</strong> {{ $peminjaman->jumlah_peminjaman }}</p>
                    <p><strong>Tanggal Peminjaman:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d-m-Y') }}</p>
                    <p><strong>Keterangan:</strong> {{ $peminjaman->keterangan ?? '-' }}</p>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection