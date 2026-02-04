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
  <title>Data Barang Masuk</title>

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
              Data Barang Masuk
              <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> Tambah Barang Masuk
              </a>
            </h5>

            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Merek</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Tanggal Masuk</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                  @forelse($data as $index => $row)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->barang->nama_barang }}</td>
                    <td>{{ $row->merek }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td>{{ $row->keterangan ?? '-' }}</td>
                    <td>{{ $row->tanggal_masuk->format('d M Y') }}</td>
                    <td>
                      <div class="dropdown">
                        <button type="button"
                          class="btn p-0 dropdown-toggle hide-arrow"
                          data-bs-toggle="dropdown">
                          <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <div class="dropdown-menu">
                          <a class="dropdown-item"
                             href="{{ route('barang-masuk.edit', $row->id) }}">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                          </a>
                          <a class="dropdown-item" href="{{ route('barang-masuk.show', $row->id)}}">
                            <i class="bi bi-eye me-1"></i> Show
                          </a>

                          <form action="{{ route('barang-masuk.destroy', $row->id) }}" method="POST">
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
                    <td colspan="6" class="text-center">Data barang masuk kosong</td>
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