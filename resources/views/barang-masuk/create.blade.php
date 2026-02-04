<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('assets') }}/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Barang Masuk</title>

  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
            <h5 class="card-header">Tambah Barang Masuk</h5>

            <div class="card-body">
              <form action="{{ route('barang-masuk.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                  <label class="form-label">Nama Barang</label>
                  <select name="barang_id" class="form-control" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $barang)
                      <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label">Merek</label>
                  <input type="text" name="merek" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Jumlah</label>
                  <input type="number" name="jumlah" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Tanggal Masuk</label>
                  <input type="date" name="tanggal_masuk" class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Keterangan</label>
                  <textarea name="keterangan" class="form-control"></textarea>
                </div>

                <button class="btn btn-primary">
                  <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">Kembali</a>

              </form>
            </div>
          </div>

        </div>
        @include('layouts.partials.footer')
      </div>
    </div>
  </div>
</div>
</body>
</html>