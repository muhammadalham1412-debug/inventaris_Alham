<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('assets') }}/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Barang</title>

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
            <h5 class="card-header">Edit Data Barang</h5>

            <div class="card-body">
              <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label class="form-label">Nama Barang</label>
                  <input type="text" name="nama_barang"
                    value="{{ $barang->nama_barang }}"
                    class="form-control" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Stok</label>
                  <input type="number" name="stok"
                    value="{{ $barang->stok }}"
                    class="form-control" required>
                </div>

                <button class="btn btn-primary">
                  <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                  Kembali
                </a>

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