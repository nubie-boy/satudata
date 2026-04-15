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

        #tabel-status-verif tbody tr td {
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

            {{-- TAMPILKAN JIKA STATUS VERIFIKASI PERLU PERBAIKAN --}}
            @if ($cek_sts_verif && $cek_sts_verif->status_verifikasi == "Perlu Perbaikan")
                <div class="panel panel-default border-panel card-view bg-warning">
                    <div class="panel-heading">
                        <div class="pull-left" style="font-weight: 900; color: #272B34; margin-right: 10px;">
                            <img src="{{ asset('img/warning.png') }}" style="width: 30px; heignt: 30px;" alt="">                    
                        </div>
                        <div class="pull-left" style="font-weight: 900; color: #272B34;">
                            {{ Str::upper($cek_sts_verif->verifikator) }} <br>
                            {{ $cek_sts_verif->status_verifikasi }} : <br>
                            {{ $cek_sts_verif->keterangan }}                      
                        </div>
                        {{-- <div style="text-align: right; color: #272B34">
                            {{ Str::title($cek_sts_verif->verifikator) }}
                        </div> --}}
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
                                    <table class="table table-bordered table-striped display" id="tabel-status-verif">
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


            <div class="panel panel-default border-panel card-view" id="div_renduk">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Data Renduk</h6>
                    </div>
                    <div style="text-align: right">
                        @if (($data->count() > 0 AND $renduk->status_pengajuan == 0) || ($renduk->status_pengajuan == 1 AND $renduk->status_verifikasi == 'produsen data'))
                            <button type="button" id="btnEditTabel" class="btn btn-info"> <i class="fa fa-edit"></i> Edit Data
                            </button>
                        @endif

                        @if (($data->count() > 0 AND $renduk->status_pengajuan == 0) || ($renduk->status_pengajuan == 1 AND $renduk->status_verifikasi == 'produsen data'))
                            <button type="button" class="btn btn-dark btn-icon left-icon" data-toggle="modal" data-target="#modal-ajukan">
                                <i class="fa fa-send"></i> Ajukan
                            </button>
                        @endif
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">

                            <form id="formData" method="POST" action="{{ route('user.rendukUpdate') }}">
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
                                                @if ($renduk->status_verifikasi == 'produsen data')
                                                    <th>Aksi</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            @foreach ($data as $item)
                                                <tr>
                                                    <td align="center">{{ $loop->iteration }}</td>
                                                    <td>
                                                        {{ $item->nama_data }}
                                                        <input type="hidden" class="form-control" name="nama_data_edit[]" value="{{ $item->nama_data }}">
                                                    </td>
                                                    <td>
                                                        {{ $item->produsen_data }}
                                                        <input type="hidden" class="form-control" name="produsen_data_edit[]" value="{{ $item->produsen_data }}">
                                                    </td>
                                                    <td>
                                                        {{ $item->klasifikasi_data }}
                                                        <input type="hidden" class="form-control" name="klasifikasi_data_edit[]" value="{{ $item->klasifikasi_data }}">
                                                    </td>
                                                    <td>
                                                        {{ $item->satuan }}
                                                        <input type="hidden" class="form-control" name="satuan_edit[]" value="{{ $item->satuan }}">
                                                    </td>
                                                    <td align="center">
                                                        {{ str_replace('.', ',', $item->nilai_2025) }}
                                                        <input type="hidden" class="form-control" step="0.01" name="nilai_2025_edit[]" value="{{ $item->nilai_2025 }}">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>


                                        @if (($data->count() > 0 AND $renduk->status_pengajuan == 0) || ($renduk->status_pengajuan == 1 AND $renduk->status_verifikasi == 'produsen data'))
                                            <tfoot>
                                                <tr>
                                                    <th colspan="6"></th>
                                                    <th style="text-align: center;">

                                                        <button type="button" id="btnBatalEdit" class="btn btn-dark btn-sm" style="display:none;">
                                                            <i class="fa fa-times-circle"></i> Batal Edit
                                                        </button>

                                                        <br>
                                                        <div style="margin-top: 2px;">
                                                            <button type="button" id="btnSimpanSemua" class="btn btn-success btn-sm" style="display: none;">
                                                                <i class="fa fa-save"></i> Simpan
                                                            </button>
                                                        </div>
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        @endif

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

@include('user.renduk.modal-ajukan')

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

    @if (Session::has('div_focus')) 
        <script>
            window.location.hash = '#div_renduk';
        </script>
    @endif

    <script>
        // ======================
        // EDIT FORM
        // ======================

        $('#btnEditTabel').click(function(){

            $('.text-view').hide();
            $('.input-edit').show();

            $('#table-body tr').each(function(){

                let td = $(this).find('td');

                ubahJadiInput(td.eq(5), 'nilai_2025_edit[]', 'number');

            });

            toggleTombolEdit(true);
        });


        function ubahJadiInput(cell, name, type='text'){

            let hidden = cell.find('input[type="hidden"]');
            let value  = hidden.val();

            cell.data('old', value);

            cell.html(`
                <input type="${type}" 
                    class="form-control form-control-sm" 
                    style="width: 200px;"
                    name="${name}" 
                    value="${value}">
            `);
        }



        function toggleTombolEdit(status){

            if(status){
                $('#btnEditTabel').hide();

                $('#btnSimpanSemua').show();
                $('#btnBatalEdit').show();
            }else{
                $('#btnEditTabel').show();

                $('#btnSimpanSemua').hide();
                $('#btnBatalEdit').hide();
            }
        }


        // ======================
        // BATAL EDIT
        // ======================
        $('#btnBatalEdit').click(function(){

            $('.text-view').show();
            $('.input-edit').hide();


            $('#table-body tr').each(function(){

                let td = $(this).find('td');

                restoreCell(td.eq(5), 'nilai_2025_edit[]');

            });

            toggleTombolEdit(false);
        });


        function restoreCell(cell, name){

            let old = cell.data('old');

            cell.html(`
                ${old}
                <input type="hidden" name="${name}" value="${old}">
            `);
        }


        // ======================
        // SIMPAN
        // ======================
        $('#btnSimpanSemua').click(function(){
            showLoader();
            $('#formData').submit();
        });


        // ======================
        // NOMOR OTOMATIS
        // ======================
        function updateNomor(){
            $('#table-body tr').each(function(i){
                $(this).find('.row-no').text(i+1);
            });
        }

    </script>
  
@endpush