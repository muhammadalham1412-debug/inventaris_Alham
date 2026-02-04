<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('assets') }}/" data-template="vertical-menu-template-free">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Barang Keluar</title>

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
            <h5 class="card-header">Edit Barang Keluar</h5>
            <div class="card-body">
              <form action="{{ route('barang-keluar.update', $barangKeluar->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label for="barang_id" class="form-label">Barang</label>
                  <select name="barang_id" id="barang_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barangs as $barang)
                      <option value="{{ $barang->id }}" {{ $barangKeluar->barang_id == $barang->id ? 'selected' : '' }}>
                        {{ $barang->nama_barang }}
                      </option>
                    @endforeach
                  </select>
                </div>

                <div class="mb-3">
                  <label for="merek" class="form-label">Merek</label>
                  <input type="text" name="merek" class="form-control" value="{{ $barangKeluar->merek }}" required>
                </div>

                <div class="mb-3">
                  <label for="jumlah" class="form-label">Jumlah</label>
                  <input type="number" name="jumlah" class="form-control" min="1" value="{{ $barangKeluar->jumlah }}" required>
                </div>

                <div class="mb-3">
                  <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                  <input type="date" name="tanggal_keluar" class="form-control" value="{{ $barangKeluar->tanggal_keluar }}" required>
                </div>

                <div class="mb-3">
                  <label for="keterangan" class="form-label">Keterangan</label>
                  <textarea name="keterangan" class="form-control" rows="3">{{ $barangKeluar->keterangan }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('barang_keluar.index') }}" class="btn btn-secondary">Kembali</a>
              </form>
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