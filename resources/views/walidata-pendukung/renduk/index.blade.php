@extends('layouts.admin')
@push('css')
    <style>
        table thead tr th {
            text-align: center;
            vertical-align: middle;
        }

        .invalid-feedback{
            display:block;
            font-size:12px;
            color:#dc3545;
        }

        table tr th {
            color: white !important;
        }

        #tabel-verif tbody tr td {
            vertical-align: top !important;
        }

    </style>
@endpush

@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-6 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">
                Data Renduk <br>
                <b><u>{{ $renduk->skpd->nama_skpd }}</u></b>
            </h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-6 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Renduk</a></li>
            <li class="active"><span>Detail</span></li>
            </ol>
        </div>
        <!-- /Breadcrumb -->
    </div>
    <!-- /Title -->
				
    <!-- Row -->
    <div class="row">
        <div class="col-sm-12 mt-5">


            @if ($renduk->status_verifikasi == "walidata pendukung")
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <button type="button" data-id="{{ $renduk->id }}" class="btn btn-primary btn-icon left-icon tombol-verifikasi"> <i class="fa fa-edit"></i>
                                Verifikasi
                            </button>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            @endif

            @if ($renduk->status_verifikasi != "walidata pendukung" AND $formVerifikasi->where('verifikator', 'Walidata')->first() == NULL AND $formVerifikasi->where('verifikator', 'Walidata Pendukung')->first() != NULL)
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <button type="button" data-id="{{ $renduk->id }}" data-uuid="{{ $renduk->uuid }}" class="btn btn-dark btn-icon left-icon tombol-batal-verifikasi"> <i class="fa fa-times-circle"></i>
                                Batal Verifikasi
                            </button>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            @endif

            {{-- FORM VERIFIKASI PERTANYAAN --}}
            @if ($formVerifikasi->count() > 0)
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Form Verifikasi</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th rowspan="2">Pertanyaan</th>
                                                <th colspan="3">Verifikator</th>
                                            </tr>
                                            <tr>
                                                <th>Walidata Pendukung</th>
                                                <th>Walidata</th>
                                                <th>BPS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr align="center">
                                                <td>Apakah data sudah terisi lengkap dan sesuai dengan satuannya?</td>
                                                <td>
                                                    @foreach ($formVerifikasi->where('verifikator', 'Walidata Pendukung') as $item)
                                                        {{ $item->jawaban }}
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach ($formVerifikasi->where('verifikator', 'Walidata') as $item)
                                                        {{ $item->jawaban }}
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @foreach ($formVerifikasi->where('verifikator', 'BPS') as $item)
                                                        {{ $item->jawaban }}
                                                    @endforeach
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- PANEL VERIFIKASI --}}
            @if ($renduk->status_pengajuan == 1)
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Status Verifikasi</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="tabel-verif" class="table table-bordered table-striped display">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th colspan="3">Status Verifikasi</th>
                                                <th rowspan="2">Status Publish</th>
                                            </tr>
                                            <tr>
                                                <th>Walidata Pendukung</th>
                                                <th>Walidata</th>
                                                <th>BPS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    @if ($renduk->verifikasi AND $renduk->verifikasi->where('verifikator', 'walidata pendukung')->count() > 0)
                                                        <div class="streamline user-activity">

                                                            @foreach ($renduk->verifikasi->where('verifikator', 'walidata pendukung') as $verif)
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
                                                    @if ($renduk->verifikasi AND $renduk->verifikasi->where('verifikator', 'walidata')->count() > 0)
                                                        <div class="streamline user-activity">

                                                            @foreach ($renduk->verifikasi->where('verifikator', 'walidata') as $verif)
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
                                                    @if ($renduk->verifikasi AND $renduk->verifikasi->where('verifikator', 'bps')->count() > 0)
                                                        <div class="streamline user-activity">

                                                            @foreach ($renduk->verifikasi->where('verifikator', 'bps') as $verif)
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
                                                    @if ($renduk->status_publish == 0)
                                                        <span class="badge badge-danger"><i class="fa fa-times"></i></span>
                                                    @else
                                                        <span class="badge badge-success"><i class="fa fa-check"></i></span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif


            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Data Renduk</h6>
                    </div>

                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">

                            <form id="formData" method="POST" action="{{ route('walidataPendukung.rendukVerifikasi') }}">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="renduk_id" value="{{ $renduk->id }}">
                                <div class="table-responsive">
                                    <table id="tabel-data" class="table table-bordered display" >
                                        <thead class="bg-primary">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Data</th>
                                                <th>Produsen Data</th>
                                                <th>Klasifikasi Data</th>
                                                <th>Satuan</th>
                                                <th>2025</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            @foreach ($data as $item)
                                                <tr>
                                                    <td align="center">{{ $loop->iteration }}</td>
                                                    <td>
                                                        {{ $item->nama_data }}
                                                    </td>
                                                    <td>
                                                        {{ $item->produsen_data }}
                                                    </td>
                                                    <td>
                                                        {{ $item->klasifikasi_data }}
                                                    </td>
                                                    <td>
                                                        {{ $item->satuan }}
                                                    </td>
                                                    <td align="center">
                                                        {{ str_replace('.', ',', $item->nilai_2025) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>	
        </div>
    </div>
    <!-- /Row -->
</div>

@include('walidata-pendukung.renduk.modal-verifikasi')
@include('walidata-pendukung.renduk.modal-batal-verifikasi')

@endsection

@push('script')    
<script src="{{ asset('assets/axios.js') }}"></script>
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <script>
                toastr.error('{{ $error }}')
            </script>
        @endforeach
    @endif

    <script>
         // VERIFIKASI
        $(".tombol-verifikasi").click(function () {
            var id = $(this).data('id');

            $("#id_renduk").val(id);
            $("#modal-verifikasi").modal('show');
        });

        // BATAL VERIFIKASI
        $(".tombol-batal-verifikasi").click(function () {
            var id = $(this).data('id');
            var uuid = $(this).data('uuid');

            $("#id_renduk_batal").val(id);
            $("#uuid_renduk_batal").val(uuid);
            $("#modal-batal-verifikasi").modal('show');
        });

        // AKTIFKAN REQUIRED KETERANGAN VERIFIKASI
        $("#status_verifikasi").change(function () {
            var sts = $(this).val();
            if (sts == "Perlu Perbaikan") {
                $("#keterangan").prop('disabled',false);
                $("#keterangan").prop('required',true);
            } else {
                $("#keterangan").prop('disabled',true);
            }
        });
    </script>
  
@endpush