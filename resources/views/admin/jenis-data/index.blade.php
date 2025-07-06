@extends('layouts.admin')
@push('css')
    <style>
        table thead tr th {
            text-align: center;
            color: white !important;
        }

        .pagination>li>a, .pagination>li>span {
            color: #0092ee;
        }

        .pagination>li.active>a, .pagination>li.active>span {
            background-color: #0092ee !important;
        }

        .pagination>.disabled>a, .pagination>.disabled>a:focus, .pagination>.disabled>a:hover, .pagination>.disabled>span, .pagination>.disabled>span:focus, .pagination>.disabled>span:hover {
            color: #0092ee;
        }

        .input-group {
            position: relative;
        }

        .input-group .clear-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            color: #aaa;
            display: none; /* disembunyikan dulu */
        }

        .clear-btn {
            z-index: 10;
        }

        .form-control-cari {
            padding-right: 30px; /* beri ruang untuk tombol X */
        }
    </style>
@endpush
@section('content')
    <div class="container">

        <!-- Title -->
        <div class="row heading-bg">
            <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
                <h5 class="txt-dark">Jenis Data</h5>
                @if (request()->query('k'))
                    <span style="font-style: italic;">Menampilkan hasil pencarian "{{ request()->query('k') }}"</span>
                @endif
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li class="active"><span>Jenis Data</span></li>
                </ol>
            </div>
            <!-- /Breadcrumb -->
        </div>
        <!-- /Title -->

        <!-- Row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <a href="{{ route('admin.jenis_data_tambah') }}" class="btn btn-primary btn-icon left-icon"> <i
                                    class="fa fa-plus-square"></i>
                                Tambah Data
                            </a>
                        </div>
                        <div class="clearfix"></div>

                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                            <div style="min-width: 250px; width: 350px;">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                    <input type="text" id="cari" class="form-control form-control-cari" onkeyup="searchTable(); toggleClearButton();" oninput="toggleClearButton()" placeholder="Cari di halaman ini...">
                                    <button type="button" class="clear-btn" onclick="clearInput()">&#10005;</button>
                                </div>
                            </div>
                            
                            <div style="min-width: 350px; width: 500px;">
                                <form action="{{ route('admin.jenis_data_cari') }}" method="GET" class="d-inline">
                                    <div class="input-group">
                                        <input type="text" name="k" class="form-control" placeholder="Cari judul data/penyelenggara" required>
                                        <span class="input-group-btn">
                                            {{-- <input type="text" name="cari" class="form-control" placeholder="Kategori" required> --}}
                                            <button type="submit" class="btn btn-primary" id="btn-cari">Cari</button>
                                            <button onclick="window.location.href='{{ route('admin.jenis_data') }}'" type="button" class="btn btn-info" id="btn-cari">Tampilkan semua data</button>
                                        </span> 
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="tabel-data" class="table table-hover table-bordered table-striped display">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th>No</th>
                                                <th>Judul Data</th>
                                                <th>Penyelenggara</th>
                                                <th>Tahun</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $item)
                                                <tr>
                                                    <td align="center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->jenis_data }}</td>
                                                    <td align="center">{{ $item->skpd->nama_skpd }}</td>
                                                    <td align="center">{{ $item->tahun }}</td>
                                                    <td align="center">
                                                        @if ($item->data_attribute->count() > 0)
                                                            <a href="{{ route('admin.data_statistik', $item->uuid) }}"
                                                                class="btn btn-info btn-icon left-icon btn-xs"><i
                                                                    class="fa fa-bar-chart"></i>Data Statistik</a>

                                                            {{-- <a href="{{ route('admin.data_statistik_cetak', $item->uuid) }}" class="btn btn-primary btn-icon left-icon btn-xs"><i class="fa fa-print"></i>Cetak Data Statistik</a> --}}
                                                        @endif

                                                        <a href="{{ route('admin.attribute', $item->uuid) }}"
                                                            class="btn btn-dark btn-icon left-icon btn-xs"><i
                                                                class="fa fa-list"></i>Variabel</a>

                                                        <a href="{{ route('admin.jenis_data_edit', $item->uuid) }}"
                                                            class="btn btn-success btn-icon left-icon btn-xs tombol-edit"><i
                                                                class="fa fa-edit"></i>Edit</a>

                                                        <button type="button"
                                                            class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus"
                                                            data-route="{{ route('admin.jenis_data_hapus', $item->uuid) }}"
                                                            data-name="{{ $item->jenis_data }}"><i
                                                                class="fa fa-trash"></i>Hapus</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    @if (request()->query('k'))
                                        <div style="display: flex;">
                                            <span style="font-weight: bold; color: black; font-size: 16px;">Jumlah data : {{ $data->count() }}</span>
                                        </div>
                                    @else
                                        <div style="display: flex; justify-content: space-between;">
                                            <span style="font-weight: bold; color: black; font-size: 16px;">Data per halaman : {{ $data->perPage() }}</span>
                                            <span style="font-weight: bold; color: black; font-size: 16px;">Jumlah semua data : {{ $data->total() }}</span>
                                        </div>

                                        {{-- PAGINATE LINK --}}
                                        <div class="row">
                                            <div class="col-md-12 pagi-area text-center">
                                                <nav aria-label="navigation">
                                                    <ul class="pagination pagination-lg">

                                                        {{-- PREVIOUS PAGE --}}
                                                        @if ($data->onFirstPage())
                                                            <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-left"></i></a></li>
                                                        @else
                                                        <li class="page-item">
                                                            <a class="page-link" title="Halaman sebelumnya" href="{{ $data->previousPageUrl() }}">
                                                                <i class="fas fa-angle-left"></i>
                                                            </a>
                                                        </li>
                                                        @endif
                                                        

                                                        {{-- PAGINATION LINKS --}}
                                                        @foreach ($data->links()->elements as $element)
                                                            @if (is_string($element))
                                                                <span class="dots">{{ $element }}</span>
                                                            @elseif (is_array($element))
                                                                @foreach ($element as $page => $url)
                                                                    @if ($page == $data->currentPage())
                                                                        <li class="page-item active">
                                                                            <a class="page-link" href="javascript:void(0)">{{ $page }}</a>
                                                                        </li>
                                                                    @else
                                                                        <li class="page-item">
                                                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                                        </li>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        @endforeach


                                                        {{-- NEXT PAGE --}}
                                                        @if ($data->hasMorePages())
                                                            <li class="page-item">
                                                                <a class="page-link" title="Halaman selanjutnya" href="{{ $data->nextPageUrl() }}">
                                                                    <i class="fas fa-angle-right"></i>
                                                                </a>
                                                            </li>
                                                        @else
                                                            <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-right"></i></a></li>
                                                        @endif
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>

                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Row -->
    </div>

    @include('layouts.modal-hapus')
@endsection

@push('script')
    <script>
        // HAPUS TEKS PENCARIAN HALAMAN INI
        function clearInput() {
            const input = document.getElementById('cari');
            input.value = '';
            toggleClearButton();
            searchTable(); // opsional: panggil fungsi pencarian ulang
        }

        function toggleClearButton() {
            const input = document.getElementById('cari');
            const clearBtn = input.nextElementSibling;
            clearBtn.style.display = input.value ? 'block' : 'none';
        }


        function searchTable() {
            var input, filter, table, tr, td, i, j, txtValue;
            input = document.getElementById("cari");
            filter = input.value.toLowerCase();
            table = document.getElementById("tabel-data");
            tr = table.getElementsByTagName("tr");

            for (i = 1; i < tr.length; i++) {
                tr[i].style.display = "none"; // sembunyikan baris
                td = tr[i].getElementsByTagName("td");

                for (j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            tr[i].style.display = ""; // tampilkan jika cocok
                            break;
                        }
                    }
                }
            }
        }
    </script>
@endpush
