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

    </style>
@endpush

@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-6 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">
                Detail Data Renduk <br>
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
        <div class="col-sm-12">
            
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <a href="{{ route('bps.rendukIndex') }}" class="btn btn-default btn-icon left-icon"> <i class="fa fa-arrow-circle-left"></i>
                            Kembali
                        </a>

                        @if ($renduk->status_verifikasi == "bps")
                            <button type="button" data-id="{{ $renduk->id }}" class="btn btn-primary btn-icon left-icon tombol-verifikasi"> <i class="fa fa-edit"></i>
                                Verifikasi
                            </button>
                        @endif

                        @if ($renduk->status_verifikasi != "bps" AND $renduk->status_publish == 0 AND $formVerifikasi->where('renduk_id', $renduk->id)->where('verifikator', 'BPS')->first() != NULL)
                            <button type="button" data-id="{{ $renduk->id }}" data-uuid="{{ $renduk->uuid }}" class="btn btn-dark btn-icon left-icon tombol-batal-verifikasi"> <i class="fa fa-times-circle"></i>
                                Batal Verifikasi
                            </button>
                        @endif
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>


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
                                                <th rowspan="2">Status Publish</th>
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
                                                <td>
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

                            <form id="formData" method="POST" action="{{ route('bps.rendukVerifikasi') }}">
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


@include('bps.renduk.modal-verifikasi')
@include('bps.renduk.modal-batal-verifikasi')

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