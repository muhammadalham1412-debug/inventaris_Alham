@extends('layouts.sneat') 

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Barang /</span> Detail Barang 
        </h4>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-header">Detail Barang</h5>
                <div class="card-body">
                    <p><strong>Nama Barang:</strong> {{ $barang->nama_barang }}</p>
                    <p><strong>Deskripsi:</strong> {{ $barang->deskripsi ?? '-' }}</p>
                    <p><strong>Stok:</strong> {{ $barang->stok }}</p>
                    <p><strong>Kategori:</strong> {{ $barang->kategori }}</p>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection