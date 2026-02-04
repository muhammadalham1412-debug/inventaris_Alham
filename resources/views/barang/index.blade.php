<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('assets') }}/"
  data-template="vertical-menu-template-free"
>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Barang</title>

  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Core CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

  <!-- Helpers -->
  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">

    {{-- Sidebar --}}
    @include('layouts.partials.sidebar')

    <div class="layout-page">

      {{-- Navbar --}}
      @include('layouts.partials.navbar')

      <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">

          <div class="card">
            <h5 class="card-header d-flex justify-content-between align-items-center">
              Data Barang
              <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> Tambah Barang
              </a>
            </h5>

            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>KodeBRG</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                  @forelse($barangs as $index => $barang)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->stok }}</td>
                    <td>
                      <div class="dropdown">
                        <button type="button"
                          class="btn p-0 dropdown-toggle hide-arrow"
                          data-bs-toggle="dropdown">
                          <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <div class="dropdown-menu">
                          <a class="dropdown-item"
                             href="{{ route('barang.edit', $barang->id) }}">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                          </a>
                          <a class="dropdown-item" href="{{ route('barang.show', $barang->id)}}">
                            <i class="bi bi-eye me-1"></i> Show
                          </a>

                          <form action="{{ route('barang.destroy', $barang->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                              class="dropdown-item text-danger"
                              onclick="return confirm('Yakin hapus data?')">
                              <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                          </form>
                        </div>
                      </div>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" class="text-center">Data barang kosong</td>
                  </tr>
                  @endforelse
                </tbody>

              </table>
            </div>
          </div>

        </div>

        {{-- Footer --}}
        @include('layouts.partials.footer')

      </div>
    </div>
  </div>
</div>

<!-- Core JS -->
<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>