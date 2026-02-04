@extends('layouts.sneat') {{-- atau layout master kamu --}}

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Barang Keluar /</span> Detail Barang Keluar
        </h4>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-header">Detail Barang Keluar</h5>
                <div class="card-body">
                    <p><strong>Barang:</strong> {{ $barangKeluar->barang->nama_barang }}</p>
                    <p><strong>Merek:</strong> {{ $barangKeluar->merek }}</p>
                    <p><strong>Jumlah:</strong> {{ $barangKeluar->jumlah }}</p>
                    <p><strong>Keterangan:</strong> {{ $barangKeluar->keterangan ?? '-' }}</p>
                    <p><strong>Tanggal Keluar:</strong> {{ \Carbon\Carbon::parse($barangKeluar->tanggal_keluar)->format('d-m-Y') }}</p>
                    <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection