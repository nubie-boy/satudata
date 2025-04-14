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
    </style>
@endpush

@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Walidata</h5>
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
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Jumlah data : {{ $jenis_data->count() }}</h6>
                    </div>
                    <div class="pull-right">
                        <div class="dropdown  pull-left">
                            <a class="dropdown-toggle weight-500" id="examplePanelDropdown" data-toggle="dropdown" href="#" aria-expanded="false" role="button" style="font-size: 20px;">
                                {{-- <i class="zmdi zmdi-eye inline-block mr-5"></i> --}}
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
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-bordered table-striped display">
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
                            </div>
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