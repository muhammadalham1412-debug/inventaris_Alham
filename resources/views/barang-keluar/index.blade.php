<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('assets') }}/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Barang Keluar</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        @include('layouts.partials.sidebar')

        <div class="layout-page">
            @include('layouts.partials.navbar')

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">

                    <div class="card">
                        <h5 class="card-header d-flex justify-content-between align-items-center">
                            Data Barang Keluar
                            <a href="{{ route('barang-keluar.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus"></i> Tambah
                            </a>
                        </h5>

                        <div class="table-responsive text-nowrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Merek</th>
                                        <th>Jumlah</th>
                                        <th>Keterangan</th>
                                        <th>Tanggal</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($barangKeluars as $i => $barang_keluar)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $barang_keluar->barang->nama_barang }}</td>
                                            <td>{{ $barang_keluar->merek }}</td>
                                            <td>{{ $barang_keluar->jumlah }}</td>
                                            <td>{{ $barang_keluar->keterangan ?? '-' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($barang_keluar->tanggal_keluar)->format('d-m-Y') }}</td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn p-0" type="button" id="dropdownMenuButton{{ $barang_keluar->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $barang_keluar->id }}">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('barang-keluar.edit', $barang_keluar->id) }}">
                                                                <i class="bi bi-pencil me-2"></i> Edit
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="{{route('barang-keluar.show', $barang_keluar->id)}}">
                                                                <i class="bi bi-eye me-2"></i>show
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('barang-keluar.destroy', $barang_keluar->id) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                                    <i class="bi bi-trash me-2"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Data kosong</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
                @include('layouts.partials.footer')
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>