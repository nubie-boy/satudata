@extends('layouts.admin')

@push('css')
    <style>
        table thead tr th {
            text-align: center;
            color: white !important;
        }

        table tbody tr td {
            vertical-align: top !important;
            max-width: 150px !important;
            white-space: normal !important;
			word-wrap: break-word;
        }

        .inline-container {
			margin-top: 5px;
			display: inline-block;
			vertical-align: middle;
		}

		.inline-image {
			width: 30px;  /* Adjust the size as needed */
			height: 30px;
			vertical-align: middle;  /* Aligns the image with the text */
		}

		.inline-text {
			vertical-align: middle;  /* Ensures text stays vertically aligned */
			font-size: 12px;
			font-weight: bold;
			color: black;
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
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Walidata</h5>
            @if (request()->query('k'))
                <span style="font-style: italic;">Menampilkan hasil pencarian "{{ request()->query('k') }}"</span>
            @endif
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>Walidata</span></li>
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
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div style="min-width: 250px; width: 350px;">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                <input type="text" id="cari" class="form-control form-control-cari" onkeyup="searchTable(); toggleClearButton();" oninput="toggleClearButton()" placeholder="Cari di halaman ini...">
                                <button type="button" class="clear-btn" onclick="clearInput()">&#10005;</button>
                            </div>
                        </div>
                        
                        <div style="min-width: 350px; width: 500px;">
                            <form action="{{ route('admin.walidataCari') }}" method="GET" class="d-inline">
                                <div class="input-group">
                                    <input type="text" name="k" class="form-control" placeholder="Cari judul data" required>
                                    <span class="input-group-btn">
                                        {{-- <input type="text" name="cari" class="form-control" placeholder="Kategori" required> --}}
                                        <button type="submit" class="btn btn-primary" id="btn-cari">Cari</button>
                                        <button onclick="window.location.href='{{ route('admin.walidataIndex') }}'" type="button" class="btn btn-info" id="btn-cari">Tampilkan semua data</button>
                                    </span> 
                                </div>
                            </form>
                        </div>
                            
                        {{-- FILTER TAMPIL DATA --}}
                            {{-- <div class="dropdown  pull-left">
                                <a class="dropdown-toggle weight-500" id="examplePanelDropdown" data-toggle="dropdown" href="#" aria-expanded="false" role="button" style="font-size: 20px;">
                                    <span>Semua Data</span> 
                                    <i class="zmdi zmdi-chevron-down caret-down" style="font-size: 20px;"></i>
                                </a>
                                <ul class="dropdown-menu bullet dropdown-menu-right" role="menu">
                                    
                                    <li role="presentation">
                                        <a href="{{ route('admin.walidataIndexPublish') }}" role="menuitem"><i class="fa fa-check-circle-o" aria-hidden="true"></i> Publish</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="{{ route('admin.walidataIndexBelumPublish') }}" role="menuitem"><i class="fa fa-times-circle-o" aria-hidden="true"></i> Belum Publish</a>
                                    </li>
                                    <li class="divider" role="presentation"></li>
                                    <li role="presentation">
                                        <a href="{{ route('admin.walidataIndex') }}" role="menuitem"><i class="fa fa-bar-chart-o" aria-hidden="true"></i> Semua Data</a>
                                    </li>
                                </ul>
                            </div> --}}
                        {{-- FILTER TAMPIL DATA --}}
                    </div>

                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tabel-data" class="table table-bordered table-striped display">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th rowspan="2">No</th>
                                            <th rowspan="2">Judul Data</th>
                                            <th rowspan="2">Penyelenggara</th>
                                            <th rowspan="2">Tahun</th>
                                            <th colspan="3">Status Verifikasi</th>
                                            <th rowspan="2">Publish</th>
                                            <th rowspan="2">Aksi</th>
                                        </tr>
                                        <tr>
                                            <th class="th-table">Walidata Pendukung</th>
                                            <th>Walidata</th>
                                            <th>BPS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($jenis_data as $item)
                                            <tr style="background-color: {{ $item->sts_warna }}">
                                                <td align="center">{{ $loop->iteration }}</td>
                                                <td>{{ $item->jenis_data }}</td>
                                                <td>{{ $item->skpd->nama_skpd }}</td>
                                                <td align="center">{{ $item->tahun }}</td>
                                                <td>
                                                    @if ($item->verifikasi->where('verifikator', 'walidata pendukung')->count() > 0)
                                                        <div class="streamline user-activity">

                                                            @foreach ($item->verifikasi->where('verifikator', 'walidata pendukung') as $verif)
                                                                <div class="sl-item">
                                                                    <a href="javascript:void(0)">
                                                                        <div class="sl-avatar avatar avatar-sm avatar-circle">
                                                                            <img class="img-responsive img-circle" src="{{ asset('img/rec.png') }}" alt="avatar" style="width: 20px !important; height: 20px !important;">
                                                                        </div>

                                                                        
                                                                        <div class="sl-content">

                                                                            @if ($verif->status_verifikasi == "Perlu Perbaikan")
                                                                                <div style="font-style: italic; font-size: 11px;">{{ $verif->status_verifikasi }}</div>
                                                                            @endif

                                                                            <p class="inline-block" style="line-height: 1.2">
                                                                                <span>
                                                                                    @if ($verif->status_verifikasi == "Perlu Perbaikan")
                                                                                        {{ $verif->keterangan }}
                                                                                    @elseif ($verif->status_verifikasi == "Sudah Verifikasi")
                                                                                        Verifikasi
                                                                                    @else
                                                                                        {{ $verif->status_verifikasi }}
                                                                                    @endif
                                                                                </span>
                                                                            </p>
                                                                            <span class="block txt-grey font-12 capitalize-font">
                                                                                <i class="fa fa-calendar"></i>
                                                                                {{ \carbon\carbon::parse($verif->created_at)->format('d-m-Y') }} |
                                                                                {{ \carbon\carbon::parse($verif->created_at)->format('H:i') }}
                                                                            </span>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            @endforeach

                                                        </div>
                                                    @else
                                                        Belum Verifikasi
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item->verifikasi->where('verifikator', 'walidata')->count() > 0)
                                                    <div class="streamline user-activity">

                                                        @foreach ($item->verifikasi->where('verifikator', 'walidata') as $verif)
                                                            <div class="sl-item">
                                                                <a href="javascript:void(0)">
                                                                    <div class="sl-avatar avatar avatar-sm avatar-circle">
                                                                        <img class="img-responsive img-circle" src="{{ asset('img/rec.png') }}" alt="avatar" style="width: 20px !important; height: 20px !important;">
                                                                    </div>

                                                                    
                                                                    <div class="sl-content">

                                                                        @if ($verif->status_verifikasi == "Perlu Perbaikan")
                                                                            <div style="font-style: italic; font-size: 11px;">{{ $verif->status_verifikasi }}</div>
                                                                        @endif

                                                                        <p class="inline-block" style="line-height: 1.2">
                                                                            <span>
                                                                                @if ($verif->status_verifikasi == "Perlu Perbaikan")
                                                                                    {{ $verif->keterangan }}
                                                                                @elseif ($verif->status_verifikasi == "Sudah Verifikasi")
                                                                                    Verifikasi
                                                                                @else
                                                                                    {{ $verif->status_verifikasi }}
                                                                                @endif
                                                                            </span>
                                                                        </p>
                                                                        <span class="block txt-grey font-12 capitalize-font">
                                                                            <i class="fa fa-calendar"></i>
                                                                            {{ \carbon\carbon::parse($verif->created_at)->format('d-m-Y') }} |
                                                                            {{ \carbon\carbon::parse($verif->created_at)->format('H:i') }}
                                                                        </span>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        @endforeach

                                                    </div>
                                                @else
                                                    Belum Verifikasi
                                                @endif
                                                </td>
                                                <td>
                                                    @if ($item->verifikasi->where('verifikator', 'bps')->count() > 0)
                                                    <div class="streamline user-activity">

                                                        @foreach ($item->verifikasi->where('verifikator', 'bps') as $verif)
                                                            <div class="sl-item">
                                                                <a href="javascript:void(0)">
                                                                    <div class="sl-avatar avatar avatar-sm avatar-circle">
                                                                        <img class="img-responsive img-circle" src="{{ asset('img/rec.png') }}" alt="avatar" style="width: 20px !important; height: 20px !important;">
                                                                    </div>

                                                                    
                                                                    <div class="sl-content">

                                                                        @if ($verif->status_verifikasi == "Perlu Perbaikan")
                                                                            <div style="font-style: italic; font-size: 11px;">{{ $verif->status_verifikasi }}</div>
                                                                        @endif

                                                                        <p class="inline-block" style="line-height: 1.2">
                                                                            <span>
                                                                                @if ($verif->status_verifikasi == "Perlu Perbaikan")
                                                                                    {{ $verif->keterangan }}
                                                                                @elseif ($verif->status_verifikasi == "Sudah Verifikasi")
                                                                                    Verifikasi
                                                                                @else
                                                                                    {{ $verif->status_verifikasi }}
                                                                                @endif
                                                                            </span>
                                                                        </p>
                                                                        <span class="block txt-grey font-12 capitalize-font">
                                                                            <i class="fa fa-calendar"></i>
                                                                            {{ \carbon\carbon::parse($verif->created_at)->format('d-m-Y') }} |
                                                                            {{ \carbon\carbon::parse($verif->created_at)->format('H:i') }}
                                                                        </span>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        @endforeach

                                                    </div>
                                                @else
                                                    Belum Verifikasi
                                                @endif
                                                </td>
                                                <td align="center">
                                                    @if ($item->status_publish == 0)
                                                        <span class="badge badge-danger"><i class="fa fa-times"></i></span>
                                                    @else
                                                        <span class="badge badge-success"><i class="fa fa-check"></i></span>
                                                    @endif
                                                </td>
                                                <td align="center">
                                                    @if ($item->data_attribute)
                                                        <a href="{{ route('admin.data_statistik', $item->uuid) }}"
                                                            class="btn btn-info btn-icon left-icon btn-xs mb-5"><i
                                                                class="fa fa-bar-chart"></i>Data Statistik</a>
                                                        
                                                        <br>
                                                    @endif

                                                    @if ($item->status_verifikasi == "walidata" && count($item->verifikasi->where('verifikator', 'bps')->where('status_verifikasi', 'Sudah Verifikasi')) > 0 && $item->status_publish == 0)
                                                        <button type="button" class="btn btn-dark btn-xs btn-icon left-icon btn-xs tombol-publish" data-id="{{ $item->id }}" data-name="{{ $item->jenis_data }}">
                                                            <i class="fa fa-send"></i>Publish
                                                        </button>
                                                    @endif

                                                    @if ($item->status_publish == 1)
                                                        <button type="button" class="btn btn-warning btn-icon left-icon btn-xs tombol-batal-publish" data-id="{{ $item->id }}" data-name="{{ $item->jenis_data }}">
                                                            <i class="fa fa-send"></i>Batal Publish
                                                        </button>
                                                    @endif

                                                    @if ($item->status_verifikasi == "walidata" && $item->status_publish == 0 && $item->sts_warna != '#abf2a2')
                                                        <div class="inline-container">
                                                            <img src="{{ asset('img/warning.png') }}" alt="Image" class="inline-image">
                                                            <span class="inline-text">PERLU VERIFIKASI</span>
                                                        </div>
                                                    @endif

                                                    @if ($item->status_verifikasi != "walidata" AND $formVerifikasi->where('jenis_data_id', $item->id)->where('verifikator', 'BPS')->first() == NULL && $formVerifikasi->where('jenis_data_id', $item->id)->where('verifikator', 'Walidata')->first() != NULL)
                                                        <div style="text-align: right;">
                                                            <button type="button" data-id="{{ $item->id }}" data-uuid={{ $item->uuid }} data-name="{{ $item->jenis_data }}" class="btn btn-dark btn-xs btn-icon left-icon tombol-batal-verifikasi"> <i class="fa fa-times-circle"></i>
                                                                Batal Verifikasi
                                                            </button>
                                                        </div>
                                                    @endif

                                                    @if (count($item->verifikasi->where('verifikator', 'walidata pendukung')->where('status_verifikasi', 'Sudah Verifikasi')) > 0 || count($item->verifikasi->where('verifikator', 'walidata')->where('status_verifikasi', 'Sudah Verifikasi')) > 0 || count($item->verifikasi->where('verifikator', 'bps')->where('status_verifikasi', 'Sudah Verifikasi')) > 0 AND $item->status_publish == 0)
                                                        <div style="margin-top: 5px;">
                                                            <button type="button" data-id="{{ $item->id }}" data-uuid={{ $item->uuid }} data-name="{{ $item->jenis_data }}" class="btn btn-xs btn-icon left-icon tombol-reset-verifikasi" style="background-color: #006A71;"> <i class="fa fa-retweet"></i>
                                                                Reset Verifikasi
                                                            </button>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                @if (request()->query('k'))
                                    <div style="display: flex;">
                                        <span style="font-weight: bold; color: black; font-size: 16px;">Jumlah data : {{ $jenis_data->count() }}</span>
                                    </div>
                                @else
                                    <div style="display: flex; justify-content: space-between;">
                                        <span style="font-weight: bold; color: black; font-size: 16px;">Data per halaman : {{ $get_jenis_data->perPage() }}</span>
                                        <span style="font-weight: bold; color: black; font-size: 16px;">Jumlah semua data : {{ $get_jenis_data->total() }}</span>
                                    </div>

                                    {{-- PAGINATE LINK --}}
                                    <div class="row">
                                        <div class="col-md-12 pagi-area text-center">
                                            <nav aria-label="navigation">
                                                <ul class="pagination pagination-lg">

                                                    {{-- PREVIOUS PAGE --}}
                                                    @if ($get_jenis_data->onFirstPage())
                                                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-left"></i></a></li>
                                                    @else
                                                    <li class="page-item">
                                                        <a class="page-link" title="Halaman sebelumnya" href="{{ $get_jenis_data->previousPageUrl() }}">
                                                            <i class="fas fa-angle-left"></i>
                                                        </a>
                                                    </li>
                                                    @endif
                                                    

                                                    {{-- PAGINATION LINKS --}}
                                                    @foreach ($get_jenis_data->links()->elements as $element)
                                                        @if (is_string($element))
                                                            <span class="dots">{{ $element }}</span>
                                                        @elseif (is_array($element))
                                                            @foreach ($element as $page => $url)
                                                                @if ($page == $get_jenis_data->currentPage())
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
                                                    @if ($get_jenis_data->hasMorePages())
                                                        <li class="page-item">
                                                            <a class="page-link" title="Halaman selanjutnya" href="{{ $get_jenis_data->nextPageUrl() }}">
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
                            {{-- PAGINATE LINK --}}

                        </div>
                    </div>
                </div>
            </div>	
        </div>
    </div>
    <!-- /Row -->
</div>

@include('admin.walidata.modal-publish')
@include('admin.walidata.modal-batal-publish')
@include('admin.walidata.modal-batal-verifikasi')
@include('admin.walidata.modal-reset-verifikasi')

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

        $(".tombol-publish").click(function () {
            var id = $(this).data('id');
            var name = $(this).data('name');

            $("#id_publish").val(id);
            $("#name_data").html(name);
            
            $("#modal-publish").modal('show');
        });

        $(".tombol-batal-publish").click(function () {
            var id = $(this).data('id');
            var name = $(this).data('name');

            $("#id_batal_publish").val(id);
            $("#name_data2").html(name);
            
            $("#modal-batal-publish").modal('show');
        });

		$(".tombol-batal-verifikasi").click(function () {
            var id = $(this).data('id');
            var uuid = $(this).data('uuid');
            var name = $(this).data('name');

            $("#id_verifikasi_batal").val(id);
            $("#uuid_jenis_data_batal").val(uuid);
            $("#nama_jenis_data").html(name);
            $("#modal-batal-verifikasi").modal('show');
        });

		$(".tombol-reset-verifikasi").click(function () {
            var id = $(this).data('id');
            var uuid = $(this).data('uuid');
            var name = $(this).data('name');

            $("#id_reset").val(id);
            $("#uuid_reset").val(uuid);
            $("#name_data_reset").html(name);

            $("#modal-reset-verifikasi").modal('show');
        });
    </script>
@endpush