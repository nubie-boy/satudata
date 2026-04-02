@extends('layouts.admin')
@push('css')

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Summernote css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
    <!-- Jasny-bootstrap CSS -->
	<link href="{{ asset('vendors/bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>


    <style>
        table thead tr th {
            text-align: center;
            color: white !important;
        }

        table tfoot tr th {
            text-align: center;
        }

        ol li::marker {
            font-weight: bold;
            color: black;
        }

        .tebal {
            font-weight: bold;
            color: black;
        }

        .form-inline .form-group {
            display: inline-block;
            margin-right: 15px;
            /* vertical-align: top; */
        }

        .form-inline .form-group label {
            display: block;
            /* margin-bottom: 5px; */
        }

        .form-inline .form-group input {
            margin-bottom: 15px;
        }

        .form-scroll-wrapper {
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 10px;
            /* border: 1px solid #ccc;
            border-radius: 5px; */
        }

        .drag-handle {
            cursor: move;
        }

        tr td.dataTables_empty {
            display: none !important;
        }

        .input-kolom {
            width: 10px;
            transition: width 0.3s ease;
        }

        .note-editor {
            z-index: 1055 !important;
        }

        .modal {
            overflow: visible !important;
        }

        .note-editable ol {
            list-style-type: decimal !important;
            margin-left: 20px !important;
            padding-left: 20px !important;
        }

        .note-editable li {
            padding-left: 5px;
            margin-bottom: 5px;
        }

        .note-editable ul {
            list-style-type: disc !important;
            margin-left: 20px !important;
            padding-left: 20px !important;
        }

        /* DI MODAL IMPORT EXCEL */
        .fileinput-filename {
            display: inline-block;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 300px;
            flex: 1;
        }

        .fileinput .form-control {
            overflow: hidden;
            display: flex;
            align-items: center;
        }
    </style>

    <!-- Morris Charts CSS -->
    {{-- <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/> --}}
@endpush
@section('content')

    <div class="container">

        <!-- Title -->
        <div class="row heading-bg">
            <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
                <h5 class="txt-dark">Data Statistik <br> {{ $jenis_data->jenis_data }}</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li><span>Jenis Data</span></li>
                    <li class="active"><span>Statistik</span></li>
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
                            <button type="button" onclick="window.history.back()" class="btn btn-default btn-icon left-icon"> <i
                                    class="fa fa-arrow-circle-left"></i>
                                Kembali
                            </button>
                            <a href="{{ route('admin.attribute', $jenis_data->uuid) }}"
                                class="btn btn-dark btn-icon left-icon"><i class="fa fa-list"></i>Variabel</a>
                        </div>
                        <div style="text-align: right;">
                            <a href="{{ route('get_pdf', $jenis_data->uuid) }}" target="_blank" type="button" class="btn btn-info">
                                PDF
                            </a>
                            <a href="{{ route('get_excel', $jenis_data->uuid) }}" class="btn btn-success">
                                {{-- <i class="fa fa-file-excel-o"></i> --}}
                                Excel
                            </a>
                            <a href="{{ route('get_json', $jenis_data->uuid) }}" target="_blank" class="btn btn-dark">
                                {{-- <i class="fa fa-file-code-o"></i> --}}
                                JSON
                            </a>
                            <a href="{{ route('get_csv', $jenis_data->uuid) }}" class="btn btn-success">
                                {{-- <i class="fa fa-file-csv"></i> --}}
                                CSV
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>


                {{-- FORM VERIFIKASI 6 POIN PERTANYAAN --}}
                @if ($formVerifikasi->count() > 0)
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Form Verifikasi</h6>
                            </div>
                            <div class="pull-right">
                                <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                                    <i class="zmdi zmdi-chevron-down" style="font-size: 30px;"></i>
                                    <i class="zmdi zmdi-chevron-up" style="font-size: 30px;"></i>
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div id="collapse_1" class="panel-wrapper collapse">
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped display">
                                            <tr>
                                                <th style="text-align: center" rowspan="2" colspan="2" class="bg-primary">Pertanyaan</th>
                                                @foreach ($formPertanyaan as $key => $item)
                                                    <th class="bg-primary">{{ $key+1 .". ".$item->judul }}</th>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                @foreach ($formPertanyaan as $key => $item)
                                                    <td style="vertical-align: top !important;">
                                                        @if ($item->url)
                                                            {{ $item->tanya }} <a href="{{ $item->url }}" target="_blank" style="color: #0000EE;">{{ $item->url }}</a>
                                                        @else    
                                                            {{ $item->tanya }}
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <th rowspan="4" class="bg-primary">Verifikator</th>
                                            </tr>
                                            <tr align="center">
                                                <th class="bg-primary">Walidata Pendukung</th>
                                                @foreach ($formVerifikasi->where('verifikator', 'Walidata Pendukung') as $item)
                                                    <td>{{ $item->jawaban_1 }}</td>
                                                    <td>{{ $item->jawaban_2 }}</td>
                                                    <td>{{ $item->jawaban_3 }}</td>
                                                @endforeach
                                            </tr>
                                            <tr align="center">
                                                <th class="bg-primary">Walidata</th>
                                                @foreach ($formVerifikasi->where('verifikator', 'Walidata') as $item)
                                                    <td>{{ $item->jawaban_1 }}</td>
                                                    <td>{{ $item->jawaban_2 }}</td>
                                                    <td>{{ $item->jawaban_3 }}</td>
                                                @endforeach
                                            </tr>
                                            <tr align="center">
                                                <th class="bg-primary">BPS</th>
                                                @foreach ($formVerifikasi->where('verifikator', 'BPS') as $item)
                                                    <td>{{ $item->jawaban_1 }}</td>
                                                    <td>{{ $item->jawaban_2 }}</td>
                                                    <td>{{ $item->jawaban_3 }}</td>
                                                @endforeach
                                            </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Ringkasan Metadata</h6>
                        </div>
                        <div style="text-align: right;">

                            {{-- TOMBOL VERIFIKASI --}}
                            @if ($jenis_data->status_verifikasi == "walidata" && $cek_verif_bps == 0)
                                <button type="button" data-id="{{ $jenis_data->id }}" class="btn btn-primary btn-sm btn-icon left-icon tombol-verifikasi"> <i class="fa fa-edit"></i>
                                    Verifikasi
                                </button>
                            @endif

                            {{-- TOMBOL BATAL VERIFIKASI --}}
                            @if ($jenis_data->status_verifikasi != "walidata" AND $formVerifikasi->where('verifikator', 'BPS')->first() == NULL AND $formVerifikasi->where('verifikator', 'Walidata')->first() != NULL)
                                <button type="button" data-id="{{ $jenis_data->id }}" data-uuid="{{ $jenis_data->uuid }}" data-name="{{ $jenis_data->jenis_data }}" class="btn btn-dark btn-sm btn-icon left-icon tombol-batal-verifikasi"> <i class="fa fa-times-circle"></i>
                                    Batal Verifikasi
                                </button>
                            @endif

                            <a href="{{ route('admin.jenis_data_edit', $jenis_data->uuid) }}"
                                class="btn btn-success btn-sm btn-icon left-icon"> <i class="fa fa-edit"></i>
                                Edit Metadata
                            </a>

                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped display">
                                    {{-- <tr>
                                        <th>No. Rekomendasi Statistik</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->no_rekomendasi_statistik }}</td>
                                    </tr> --}}
                                    <tr>
                                        <th>Judul Data</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->jenis_data }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tema</th>
                                        <td>:</td>
                                        <td>
                                            {{ !empty($jenis_data->bidang_urusan) ? $jenis_data->bidang_urusan->bidang_urusan : '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tahun</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->tahun }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penyelenggara</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->skpd->nama_skpd }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat Penyelenggara</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->alamat_penyelenggara }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penanggung Jawab</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->penanggung_jawab }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jabatan Penanggung Jawab</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->jabatan_penanggung_jawab }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tujuan Kegiatan</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->tujuan_kegiatan }}</td>
                                    </tr>
                                    <tr>
                                        <th>Klasifikasi Akses Data</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->klasifikasi_akses_data }}</td>
                                    </tr>
                                    <tr>
                                        <th>Frekuensi Pemutakhiran Data</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->frekuensi_pemutakhiran_data }}</td>
                                    </tr>
                                    <tr>
                                        <th>Variabel Utama</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->variabel_utama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Cakupan Wilayah</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->cakupan_wilayah }}</td>
                                    </tr>
                                    <tr>
                                        <th>Cara Pengumpulan Data</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->cara_pengumpulan_data }}</td>
                                    </tr>
                                    <tr>
                                        <th>Petugas Pengumpulan Data</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->petugas_pengumpulan_data }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAMBAH DATA LANGSUNNG DI FORM --}}
                <div class="panel panel-default border-panel card-view" id="tries">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Data Statistik</h6>
                        </div>

                        <div style="float: right">
                            <button class="btn btn-success btn-sm btn-icon left-icon" data-toggle="modal" data-target="#modal-import">
                                Import Excel
                            </button>
                        </div>

                        <div style="text-align: right;">
                            @if (($cek_tipe_data_attr->get('skpd') || $cek_tipe_data_attr->get('kecamatan') || $cek_tipe_data_attr->get('kelurahan')))
                                <a href="{{ route('admin.muatDataTipe', $jenis_data->uuid) }}"
                                    class="btn btn-dark btn-icon left-icon" onclick="showLoader()"> <i class="fa fa-plus-square"></i>
                                    Muat Data
                                </a>
                            @endif
                        </div>

                        <div class="clearfix"></div>
                    </div>               
                    

                    {{-- TABEL DATA --}}
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">

                                <form id="formDataStatistik" action="{{ route('admin.data_statistik_simpan', $jenis_data->id) }}" method="POST" class="form-inline" onsubmit="return handleBeforeSubmit()">
                                    @csrf
                                    <div class="table-responsive">
                                        <table id="datable_custom" class="table table-bordered table-striped display">
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>#</th>
                                                    <th {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>
                                                        No
                                                    </th>

                                                    @foreach ($jenis_data->data_attribute->sortBy('urutan') as $item)
                                                        <th
                                                            @if ($item->set_colspan && $item->set_colspan > 0) colspan="{{ $item->set_colspan }}" @elseif ($jenis_data->globalRowSpan > 0) rowspan="2" @endif>
                                                            {{ $item->nama_attribute }}
                                                        </th>
                                                    @endforeach

                                                    <th {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>
                                                        Aksi
                                                    </th>
                                                </tr>

                                                @if ($jenis_data->globalRowSpan > 0)
                                                    <tr>
                                                        @foreach ($jenis_data->data_attribute as $key => $attribute)
                                                            @foreach ($attribute->attribute_detail as $item)
                                                                <th>{{ $item->detail_attribute }}</th>
                                                            @endforeach
                                                        @endforeach
                                                    </tr>
                                                @endif

                                            </thead>

                                            <tbody id="tableBody">
                                                @foreach ($result as $key => $item)
                                                    <tr align="center" data-kode-input="{{ $item['kode_input'] }}" id="row-{{ $item['kode_input'] }}">
                                                        <td class="drag-handle" align="center">
                                                            <i class="fa fa-bars"></i>
                                                        </td>
                                                        <td class="no-urut-sort">0</td>

                                                        @foreach ($item['raw_inputs'] as $index => $dataInput)
                                                            <td>
                                                                @if ($dataInput['tipe_data'] == 'number')
                                                                    <span class="display-span cell-number" data-index="{{ $index }}">
                                                                        {{ $dataInput['value'] !== null && $dataInput['value'] !== ' ' ? format_rupiah($dataInput['value']) : '' }}
                                                                    </span>
                                                                    <input type="text" class="form-control money edit-input" value="{{ $dataInput['value'] !== null && $dataInput['value'] !== ' ' ? format_rupiah($dataInput['value']) : '' }}" style="display: none;" style="width: 100%">
                                                                    <input type="hidden" class="form-control rupiahasli edit-input" name="input_edit[]" value="{{ $dataInput['value'] }}" style="display: none;">
                                                                @else
                                                                    <span class="display-span">{{ $dataInput['value'] }}</span>
                                                                    <input type="text" class="form-control edit-input" name="input_edit[]" value="{{ $dataInput['value'] }}" style="display: none;" style="width: 100%">
                                                                @endif

                                                                <input type="hidden" name="attribute_id_edit[]" value="{{ $dataInput['attribute_id'] }}">
                                                                <input type="hidden" name="attribute_detail_id_edit[]" value="{{ $dataInput['attribute_detail_id'] }}">
                                                                <input type="hidden" name="form_group_edit[]" class="form-group-field" value="{{ $key }}">
                                                            </td>
                                                        @endforeach

                                                        <td>
                                                            {{-- <a href="{{ route('admin.data_statistik_edit', [$jenis_data->uuid, $item['kode_input']]) }}"
                                                                class="btn btn-success btn-icon left-icon btn-xs"><i
                                                                    class="fa fa-edit"></i>Edit</a> --}}

                                                            <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus-datastat" data-route="{{ route('admin.data_statistik_hapus', $item['kode_input']) }}" data-kodeInput="{{ $item['kode_input'] }}" style="display: none;">
                                                                <i class="fa fa-trash"></i>Hapus</button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                            {{-- TEMPLATE UNTUK DI CLONE FORMAT TABEL --}}
                                            <tbody id="manualFormBody">
                                                <template id="form-template1">
                                                    <tr align="center" class="form-row">
                                                        <td><i class="fa fa-bars"></i></td>
                                                        <td class="no-urut"></td>
                                                
                                                        @foreach ($jenis_data->data_attribute->sortBy('urutan') as $attribute)
                                                            @if (count($attribute->attribute_detail) > 0)
                                                                @foreach ($attribute->attribute_detail as $detail)
                                                                    <td>
                                                                        @if ($detail->tipe_data == 'number')
                                                                            <input type="text" class="form-control money input-kolom" style="width: 100%">
                                                                            <input type="hidden" class="form-control rupiahasli" name="input[]">
                                                                        @else
                                                                            <input type="text" class="form-control input-kolom" name="input[]" style="width: 100%">
                                                                        @endif
                                                                        <input type="hidden" name="attribute_id[]" value="{{ $attribute->id }}">
                                                                        <input type="hidden" name="attribute_detail_id[]" value="{{ $detail->id }}">
                                                                        <input type="hidden" name="form_group[]" class="form-group-field" value="0">
                                                                    </td>
                                                                @endforeach
                                                            @else
                                                                <td>
                                                                    @if ($attribute->tipe_data == 'number')
                                                                        <input type="text" class="form-control money input-kolom" style="width: 100%">
                                                                        <input type="hidden" class="form-control rupiahasli" name="input[]">
                                                                    @else
                                                                        <input type="text" class="form-control input-kolom" name="input[]" style="width: 100%">
                                                                    @endif
                                                                    <input type="hidden" name="attribute_id[]" value="{{ $attribute->id }}">
                                                                    <input type="hidden" name="attribute_detail_id[]" value="">
                                                                    <input type="hidden" name="form_group[]" class="form-group-field" value="0">
                                                                </td>
                                                            @endif
                                                        @endforeach
                                                
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-xs" onclick="hapusFormTabel(this)">
                                                                <i class="fa fa-trash"></i> Hapus
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </template>   
                                            </tbody>
                                            {{-- TEMPLATE UNTUK DI CLONE FORMAT TABEL --}}

                                            <tfoot>
                                                <tr id="footerRow">
                                                    <th class="footerRowSpan"></th>
                                                    @foreach ($sum as $index => $value)
                                                        @if (isset($tipeDataKolom[$index]) && $tipeDataKolom[$index] === 'number')
                                                            <th data-role="footer-sum" data-index="{{ $index }}">{{ format_rupiah($value) }}</th>
                                                        @else
                                                            <th>-</th>
                                                        @endif
                                                    @endforeach
                                                    <th>
                                                        <button type="button" id="btnTambahTabel" onclick="tambahFormTabel()"
                                                            class="btn btn-primary btn-sm"> <i class="fa fa-plus-square"></i>
                                                            Tambah Data
                                                        </button>

                                                        <button type="button" id="btnBatalTambah" onclick="batalTambahFormTabel()" class="btn btn-dark btn-sm" style="display: none;">
                                                            <i class="fa fa-times-circle"></i> Batal Tambah
                                                        </button>

                                                        <button type="button" id="btnEditTabel" onclick="editFormTabel()"
                                                            class="btn btn-info btn-sm"> <i class="fa fa-edit"></i>
                                                            Edit Data
                                                        </button>
                                                        
                                                        <button type="button" id="btnBatalEdit" onclick="batalEditFormTabel()" class="btn btn-dark btn-sm" style="display: none;">
                                                            <i class="fa fa-times-circle"></i> Batal Edit
                                                        </button>

                                                        <br>
                                                        <div style="margin-top: 2px;">
                                                            <button type="button" id="btnSimpanSemua" class="btn btn-success btn-sm" style="display: none;" onclick="showLoader(); submitForm();">
                                                                <i class="fa fa-save"></i> Simpan
                                                            </button>

                                                            <button type="button" data-toggle="modal" data-target="#modal-hapus-semua" id="btnHapusSemua" class="btn btn-danger btn-sm">
                                                                <i class="fa fa-trash"></i> Hapus Semua Data
                                                            </button>
                                                        </div>
                                                        

                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </form>
                            </div>

                            <br><br>
                            <div style="margin-bottom: 5px;" id="div_catatan">
                                <button class="btn btn-success btn-icon left-icon custom-btn tombol-edit-catatan" data-uuid="{{ $jenis_data->uuid }}"><i class="fa fa-edit" ></i>Edit Catatan</button>
                            </div>

                            <div style="color: black; word-wrap: break-word; white-space: normal;">
                                <span style="font-weight: bold;">Catatan :</span> <br>
                                <div style="margin-left: 15px;">
                                    {!! $jenis_data->catatan !!}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>




                {{-- DEFINISI OPERASIONAL --}}
                <div class="panel panel-default border-panel card-view" id="div_definisi">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Definisi Operasional</h6>
                        </div>
                        {{-- <div style="text-align: right;">
                            <button type="button" id="tombol-tambah-definisi" data-route="{{ route('admin.definisi_operasional_simpan', $jenis_data->id) }}" class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                                Tambah data
                            </button>
                        </div> --}}
                        <div class="clearfix"></div>
                    </div>

                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped display tabel-data">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th>No</th>
                                                <th>Variabel</th>
                                                <th>Definisi Operasional</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($definisi_operasional as $item)
                                                <tr align="center">
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td align="left">{{ $item->variabel }}</td>
                                                    <td align="left">{{ $item->definisi_operasional }}</td>
                                                    <td>
                                                        <button type="button" data-route="{{ route('admin.definisi_operasional_update', $item->uuid) }}" data-uuid="{{ $item->uuid }}" class="btn btn-success btn-xs btn-icon left-icon tombol-edit-definisi"> <i class="fa fa-edit"></i>
                                                            Edit
                                                        </button>

                                                        {{-- <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus" data-route="{{ route('admin.definisi_operasional_hapus', $item->uuid) }}" data-name="Definisi Operasional">
                                                            <i class="fa fa-trash"></i> Hapus
                                                        </button> --}}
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
                {{-- DEFINISI OPERASIONAL --}}

                @include('admin.data-statistik.modal-tambah-definisi')
                @include('admin.data-statistik.modal-edit-definisi')
                @include('admin.data-statistik.modal-edit-catatan')


                {{-- GRAFIK --}}
                    {{-- <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                @if ($grafik || $label || $datagrafik)
                                    <btutton type="button" id="tombol-edit-set-grafik"
                                        data-route="{{ route('admin.data_statistik_update_grafik', $datagrafik->uuid) }}"
                                        data-uuid="{{ $datagrafik->uuid }}" class="btn btn-success btn-icon left-icon"> <i
                                            class="fa fa-edit"></i>
                                        Edit tampilan data grafik
                                    </btutton>
                                @else
                                    <btutton type="button" data-toggle="modal" data-target="#setting-grafik"
                                        class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                                        Tampilan data grafik
                                    </btutton>
                                @endif
                            </div>
                            <div class="clearfix"></div>
                        </div>

                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped display">
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th>Nama Label</th>
                                                    <th>Dataset</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr align="center">
                                                    @if ($datagrafik)
                                                        <td>{{ $datagrafik->ket_nama_label }}</td>
                                                        <td>{{ $datagrafik->ket_dataset }}</td>
                                                    @endif
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    {{-- @include('admin.data-statistik.modal-setting-grafik')
                    @include('admin.data-statistik.modal-edit-setting-grafik')


                    @if ($grafik || $label)
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="panel panel-primary border-panel card-view">
                                    <div class="panel-heading ">
                                        <div class="pull-left">
                                            <h6 class="panel-title txt-light">bar Chart</h6>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body">
                                            <canvas id="chart_2" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="panel panel-primary border-panel card-view">
                                    <div class="panel-heading ">
                                        <div class="pull-left">
                                            <h6 class="panel-title txt-light">bar Chart per tahun</h6>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body">
                                            <div id="morris_extra_bar_chart" class="morris-chart"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif --}}
                {{-- // GRAFIK --}}

            </div>
            <!-- /Col -->
        </div>
        <!-- /Row -->
    </div>


    @include('admin.data-statistik.hapus')
    @include('admin.data-statistik.hapus-semua')
    @include('admin.walidata.modal-verifikasi')
    @include('admin.walidata.modal-batal-verifikasi')
    @include('admin.data-statistik.modal-import')
@endsection

@push('script')

    @if (Session::has('stat_focus')) 
        <script>
            window.location.hash = '#tries';
        </script>
    @endif

    @if (Session::has('def_focus')) 
        <script>
            window.location.hash = '#div_definisi';
        </script>
    @endif

    @if (Session::has('def_catatan')) 
        <script>
            window.location.hash = '#div_catatan';
        </script>
    @endif

	<script src="{{ asset('vendors/bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.min.js') }}"></script>

    <script>
        function submitForm() {
            const form = document.getElementById('formDataStatistik');
            const formActionRoute = document.getElementById('formDataStatistik').action;
            const methodInput = form.querySelector('input[type="hidden"][name="_method"]');

            // SIMPAN
            if (!methodInput) {
                const formBody = document.getElementById('manualFormBody');

                // Ambil semua input dari form
                const attributeIds = [];
                const attributeDetailIds = [];
                const inputs = [];
                const formGroups = [];

                formBody.querySelectorAll('tr').forEach(tr => {
                    tr.querySelectorAll('input[name="attribute_id[]"]').forEach(input => {
                        attributeIds.push(input.value);
                    });

                    tr.querySelectorAll('input[name="attribute_detail_id[]"]').forEach(input => {
                        attributeDetailIds.push(input.value);
                    });

                    tr.querySelectorAll('input[name="input[]"]').forEach(input => {
                        inputs.push(input.value);
                    });

                    tr.querySelectorAll('input[name="form_group[]"]').forEach(input => {
                        formGroups.push(input.value);
                    });
                });

                // Buat objek payload
                const data = {
                    attribute_id: attributeIds,
                    attribute_detail_id: attributeDetailIds,
                    input: inputs,
                    form_group: formGroups
                };

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch(formActionRoute, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(async (res) => {
                    const contentType = res.headers.get('content-type');

                    if (contentType && contentType.includes('application/json')) {
                        const json = await res.json();

                        if (json.status === 'success') {
                            toastr.success(json.message || 'Data berhasil disimpan');

                            if (json.autofocus) {
                                sessionStorage.setItem('autofocus', 'true');
                                sessionStorage.setItem('autofocusTarget', '#tries');
                            }

                            if (json.redirect) {
                                setTimeout(() => {
                                    window.location.href = json.redirect;
                                }, 1000);
                            }
                        } else {
                            toastr.error(json.message || 'Gagal menyimpan data.');
                        }
                    } else {
                        const text = await res.text(); // Tangani jika bukan JSON
                        console.error('Respon bukan JSON:', text);
                        toastr.error('Server mengembalikan respon yang tidak valid.');
                    }
                })
                .catch(async error => {
                    if (error.json) {
                        const err = await error.json();
                        console.error('Validation error:', err);
                        alert('Terjadi kesalahan. Periksa input!');
                    } else {
                        console.error('Unexpected error:', error);
                        alert('Gagal menyimpan data.');
                    }
                });
            } 
            
            // UPDATE
            else {

                const rows = document.querySelectorAll('#tableBody tr');                
                let rawData = [];

                rows.forEach((row) => {
                    const tds = row.querySelectorAll('td');

                    // Loop setiap kolom (td) di dalam baris
                    tds.forEach((td) => {
                        const attrId    = td.querySelector('input[name="attribute_id_edit[]"]')?.value;
                        const detailId  = td.querySelector('input[name="attribute_detail_id_edit[]"]')?.value;
                        const groupId   = td.querySelector('input[name="form_group_edit[]"]')?.value;

                        // Ambil semua input (bisa 1 atau 2: untuk number = money + rupiahasli)
                        const inputElements = td.querySelectorAll('input[name="input_edit[]"]');
                        const inputVals = Array.from(inputElements).map(el => el.value);

                        if (attrId !== undefined) {
                            inputVals.forEach(val => {
                                rawData.push({
                                    attribute_id: attrId,
                                    attribute_detail_id: detailId,
                                    input: val,
                                    kode_input: groupId
                                });
                            });
                        }
                    });
                });

                // Kirim sebagai JSON via fetch
                fetch(formActionRoute, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ data: rawData })
                })
                .then(async (res) => {
                    const contentType = res.headers.get('content-type');

                    if (contentType && contentType.includes('application/json')) {
                        const json = await res.json();

                        if (json.status === 'success') {
                            toastr.success(json.message || 'Data berhasil diubah');

                            if (json.autofocus) {
                                sessionStorage.setItem('autofocus', 'true');
                                sessionStorage.setItem('autofocusTarget', '#tries');
                            }

                            if (json.redirect) {
                                setTimeout(() => {
                                    window.location.href = json.redirect;
                                }, 1000);
                            }
                        } else {
                            toastr.error(json.message || 'Gagal mengubah data.');
                        }
                    } else {
                        const text = await res.text(); // Tangani jika bukan JSON
                        console.error('Respon bukan JSON:', text);
                        toastr.error('Server mengembalikan respon yang tidak valid.');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    toastr.error('Terjadi kesalahan saat mengirim data.');
                });

            }
        }


        document.addEventListener('DOMContentLoaded', function () {
            const autofocus = sessionStorage.getItem('autofocus');
            const target = sessionStorage.getItem('autofocusTarget');

            if (autofocus === 'true' && target) {
                // Scroll ke elemen tujuan
                window.location.hash = target;

                // Bersihkan setelah digunakan
                sessionStorage.removeItem('autofocus');
                sessionStorage.removeItem('autofocusTarget');
            }
        });
    </script>


    <!-- Summernote Plugin JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

    <script>
        $(document).ready(function () {
            // Inisialisasi editor di luar event modal
            $('#catatan').summernote({
                height: 300,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });

            $('.tombol-edit-catatan').click(function () {
                var uuid = $(this).data('uuid');

                axios.post('{{ route('admin.editCatatan') }}', { id: uuid })
                .then(function (response) {
                    let data = response.data;

                    // Isi konten summernote langsung
                    $('#catatan').summernote('code', data.catatan);

                    // Buka modal
                    $('#edit-catatan').modal('show');
                });
            });

            // Optional: Bersihkan jika modal ditutup
            $('#edit-catatan').on('hidden.bs.modal', function () {
                $('#catatan').summernote('reset');
            });
        });

    </script>

    <script>

        function handleBeforeSubmit() {
            const inputList = document.querySelectorAll('input[name="input[]"]');
            const attrIdList = document.querySelectorAll('input[name="attribute_id[]"]');
            const detailIdList = document.querySelectorAll('input[name="attribute_detail_id[]"]');
            const groupIdList = document.querySelectorAll('input[name="form_group[]"]');

            // Debug index dan nilainya
            for (let i = 0; i < inputList.length; i++) {
                console.log(`Row ${i}:`, {
                    input: inputList[i].value,
                    attr: attrIdList[i]?.value,
                    detail: detailIdList[i]?.value,
                    group: groupIdList[i]?.value,
                });
            }

            if (
                inputList.length !== attrIdList.length ||
                inputList.length !== detailIdList.length ||
                inputList.length !== groupIdList.length
            ) {
                alert('Ada input yang tidak lengkap. Cek di console log.');
                return false;
            }

            return true;
        }


        function setupInputKolom(input) {
            input.addEventListener('input', function () {
                this.style.width = this.value.length > 0 ? '400px' : '50px';
            });

            input.addEventListener('focus', function () {
                this.style.width = '400px';
            });

            input.addEventListener('blur', function () {
                if (!this.value) this.style.width = '50px';
            });
        }

        // Jalankan setup pada semua input awal
        document.querySelectorAll('.input-kolom').forEach(setupInputKolom);
    </script>

    <!-- sortable -->
	<script src="{{ asset('assets/dist/js/jquery-ui.min.js') }}"></script>
	<script src="{{ asset('assets/dist/js/sortable.min.js') }}"></script>

    <script>
        $(function () {
            aktifkanFormatUang();
            enableSortable();
            updateNomorUrutSort();
            cekDanTriggerTombolEdit();
            triggerTombolHapusSemua();
            tfootTh();
        });

        // let dataTable = null;
        let latestUrutan = [];

        // UNTUK KEBUTUHAN HAPUS LANGSUNG VIA AJAX  --------------------------------------------------------------------------
            let selectedKodeInput = null;
            let selectedRoute = null;
        // UNTUK KEBUTUHAN HAPUS LANGSUNG VIA AJAX  --------------------------------------------------------------------------

        // INISIASI SORTABLE  --------------------------------------------------------------------------
            let sortableInstance = null;

            document.addEventListener('DOMContentLoaded', function () {
                const tableBody = document.getElementById('tableBody');
                
                // Inisialisasi DataTable
                // dataTable = $('#datable_custom').DataTable({
                //     retrive: true
                // });

                // Inisialisasi Sortable
                sortableInstance = new Sortable(tableBody, {
                    animation: 150,
                    handle: '.drag-handle',
                    onEnd: function () {
                        const rows = document.querySelectorAll('#tableBody tr');
                        const urutanBaru = [];

                        rows.forEach((row, index) => {
                            const kodeInput = row.dataset.kodeInput;
                            if (kodeInput) {
                                urutanBaru.push({ kode_input: kodeInput, urutan: index + 1 });
                            }
                        });

                        latestUrutan = [...urutanBaru]; // Simpan urutan terakhir

                        // Kirim via AJAX
                        fetch("{{ route('admin.data_statistik_urutkan', $jenis_data->id) }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ data: urutanBaru })
                        })
                        .then(res => res.json())
                        .then(response => {
                            console.log("Urutan berhasil disimpan:", response);   

                            updateNomorUrutSort();
                            updateFormGroupOrder();

                        })
                        .catch(err => {
                            console.error("Gagal menyimpan urutan:", err);
                        });
                    }
                });
            });

            // Fungsi untuk men-disable sortable
            function disableSortable() {
                if (sortableInstance) {
                    sortableInstance.option("disabled", true);
                    // console.log('Sortable disabled');
                }
            }

            // Fungsi untuk men-enable sortable
            function enableSortable() {
                if (sortableInstance) {
                    sortableInstance.option("disabled", false);
                    // console.log('Sortable enabled');
                }
            }

            // Fungsi update nomor urut
            function updateNomorUrutSort() {
                const rows = document.querySelectorAll('#tableBody tr');
                rows.forEach((row, index) => {
                    const cell = row.querySelector('td.no-urut-sort');
                    if (cell) {
                        cell.textContent = index + 1;

                        // Opsional: highlight perubahan
                        cell.style.transition = 'background-color 0.5s';
                        cell.style.backgroundColor = '#ffff99';
                        setTimeout(() => {
                            cell.style.backgroundColor = '';
                        }, 800);
                    }
                });
            }

            function updateFormGroupOrder() {
                const rows = document.querySelectorAll('#tableBody tr');
                const groupMap = new Map();
                let groupIndex = 0;

                rows.forEach(row => {
                    const kodeInput = row.getAttribute('data-kode-input');

                    // Beri index baru hanya jika belum ada untuk kodeInput ini
                    if (!groupMap.has(kodeInput)) {
                        groupMap.set(kodeInput, groupIndex);
                        groupIndex++;
                    }

                    const groupInputs = row.querySelectorAll('input[name="form_group_edit[]"]');
                    groupInputs.forEach(input => {
                        input.value = groupMap.get(kodeInput);
                    });
                });
            }


            function reorderTableRowsByUrutan(urutanBaru) {
                const tbody = document.getElementById('tableBody');
                const currentRows = Array.from(tbody.querySelectorAll('tr'));
                const rowMap = {};

                // Buat map berdasarkan data-kode-input
                currentRows.forEach(row => {
                    const kodeInput = row.dataset.kodeInput;
                    if (kodeInput) {
                        rowMap[kodeInput] = row;
                    }
                });

                // Susun ulang baris berdasarkan urutanBaru
                urutanBaru.forEach(item => {
                    const row = rowMap[item.kode_input];
                    if (row) {
                        tbody.appendChild(row); // Memindahkan elemen ke urutan baru
                    }
                });
            }
        // INISIASI SORTABLE  --------------------------------------------------------------------------
        

        // TAMBAH LANGSUNG KE TABEL ------------------------------------------------------------------- 
            let displayCounter = {{ count($result) }}; // Untuk kolom "No" (melanjutkan)
            let formGroupIndex = 0; // Untuk input form_group[], dari 0
            let currentIndex = 0;

            function tambahFormTabel() {
                const template = document.getElementById('form-template1');
                const clone = template.content.cloneNode(true);

                // Pasang event handler input dinamis
                clone.querySelectorAll('.input-kolom').forEach(setupInputKolom);

                // Nonaktifkan sortable
                disableSortable();

                updateNomorUrutSort();

                // Update tampilan nomor urut (kolom "No")
                const noUrutCell = clone.querySelector('.no-urut');
                if (noUrutCell) {
                    noUrutCell.textContent = displayCounter + 1;
                }

                // Set form_group[] mulai dari 0, 1, 2, dst.
                clone.querySelectorAll('.form-group-field').forEach(input => {
                    input.value = formGroupIndex;
                });

                // document.getElementById('tableBody').appendChild(clone);
                document.getElementById('manualFormBody').appendChild(clone);

                // Naikkan nomor dan index
                displayCounter++;
                formGroupIndex++;

                document.getElementById('btnBatalTambah').style.display = 'inline-block';
                document.getElementById('btnHapusSemua').style.display = 'none';
                $('.tombol-hapus-datastat').show();

                aktifkanFormatUang();
                toggleSimpanButton();
            }

            function batalTambahFormTabel() {
                const rows = document.querySelectorAll('#manualFormBody .form-row');

                rows.forEach(row => {
                    row.remove();
                });

                // Reset ulang nomor urut dan indeks form_group
                cekDanTriggerTombolEdit();
                triggerTombolHapusSemua();
                resetCloneRows();


                // Sembunyikan tombol batal tambah & simpan
                document.getElementById('btnBatalTambah').style.display = 'none';
                document.getElementById('btnSimpanSemua').style.display = 'none';
            }

            function hapusFormTabel(button) {
                const row = button.closest('tr');

                if (row) {
                    row.remove();
                }

                cekDanTriggerTombolEdit();
                triggerTombolHapusSemua();
                updateNomorUrutSort();
                resetCloneRows(); // Reset ulang nomor urut dan form_group hanya untuk clone
            }

            function resetCloneRows() {
                const rows = document.querySelectorAll('#manualFormBody .form-row');
                // let startingNo = {{ count($result) }};

                let startingNo = document.querySelectorAll('#tableBody tr').length;
                formGroupIndex = 0; // Ulangi dari 0 untuk form_group[]

                rows.forEach((row, index) => {
                    // Perbarui tampilan nomor urut
                    const noCell = row.querySelector('.no-urut');
                    if (noCell) {
                        noCell.textContent = startingNo + index + 1;
                    }

                    // Set ulang form_group[] mulai dari 0
                    row.querySelectorAll('.form-group-field').forEach(input => {
                        input.value = index;
                    });
                });

                displayCounter = startingNo + rows.length;
                formGroupIndex = rows.length;

                if (formGroupIndex == 0) {
                    document.getElementById('btnBatalTambah').style.display = 'none';
                    $('.tombol-hapus-datastat').hide();
                    enableSortable();
                }

                toggleSimpanButton();
            }

            function resetCloneRowsEventEdit() {
                const rows = document.querySelectorAll('#manualFormBody .form-row');
                // let startingNo = {{ count($result) }};

                let startingNo = document.querySelectorAll('#tableBody tr').length;
                formGroupIndex = 0; // Ulangi dari 0 untuk form_group[]

                rows.forEach((row, index) => {
                    // Perbarui tampilan nomor urut
                    const noCell = row.querySelector('.no-urut');
                    if (noCell) {
                        noCell.textContent = startingNo + index + 1;
                    }

                    // Set ulang form_group[] mulai dari 0
                    row.querySelectorAll('.form-group-field').forEach(input => {
                        input.value = index;
                    });
                });

                displayCounter = startingNo + rows.length;
                formGroupIndex = rows.length;
            }

            function toggleSimpanButton() {
                const hasCloneRows = document.querySelectorAll('#manualFormBody .form-row').length > 0;
                const simpanButton = document.getElementById('btnSimpanSemua');
                const tombolEdit = document.getElementById('btnEditTabel');

                if (hasCloneRows) {
                    simpanButton.style.display = 'inline-block';
                    tombolEdit.style.display = 'none';
                } else {
                    simpanButton.style.display = 'none';
                }
            }
        // TAMBAH LANGSUNG KE TABEL --------------------------------------------------------------------------


        // TRIGGER TOMBOL HAPUS SEMUA DATA
            function triggerTombolHapusSemua() {
                const rowsClone = $('#manualFormBody tr').length;
                const rowsTable = $('#tableBody tr').length;
                const hapusButton = document.getElementById('btnHapusSemua');

                if (rowsTable === 0 && rowsClone === 0) {
                    hapusButton.style.display = 'none';
                } else
                if (rowsTable > 0 && rowsClone === 0) {
                    hapusButton.style.display = 'inline-block';
                } else
                if (rowsTable > 0 && rowsClone > 0) {
                    hapusButton.style.display = 'none';
                }
            }
        // TRIGGER TOMBOL HAPUS SEMUA DATA


        // TRIGGER TOMBOL EDIT DATA
            function cekDanTriggerTombolEdit() {
                const tombolEdit = document.getElementById('btnEditTabel');
                const tombolBatalEdit = document.getElementById('btnBatalEdit');

                const rowCount = $('#manualFormBody tr').length;
                const rows = $('#tableBody tr').length;

                if (rowCount > 0 && tombolBatalEdit.style.display == 'inline-block') {
                    tombolEdit.style.display = 'none';
                } else if (rowCount > 0 && rows === 0 && tombolBatalEdit.style.display == 'inline-block') {
                    tombolEdit.style.display = 'none';
                } else if (rowCount === 0 && rows === 0 && tombolBatalEdit.style.display == 'none') {
                    tombolEdit.style.display = 'none';
                } else if (rowCount === 0 && rows > 0 && tombolBatalEdit.style.display == 'none') {
                    tombolEdit.style.display = 'inline-block';
                } else if (rowCount > 0 && rows > 0 && tombolBatalEdit.style.display == 'inline-block') {
                    tombolEdit.style.display = 'none';
                }
            }
        // TRIGGER TOMBOL EDIT DATA


        // EDIT LANGSUNG DI TABEL --------------------------------------------------------------------------
            function editFormTabel() {                
                // Nonaktifkan DataTable
                // if (dataTable) {
                //     dataTable.destroy();
                // }

                const form = document.getElementById('formDataStatistik');

                // Ganti action URL ke route update
                form.action = "{{ route('admin.data_statistik_update', $jenis_data->id) }}";

                const csrfInput = form.querySelector('input[name="_token"]');

                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'PUT';

                csrfInput.insertAdjacentElement('afterend', methodInput);

                if (latestUrutan.length > 0) {
                    reorderTableRowsByUrutan(latestUrutan);
                    updateNomorUrutSort();
                }

                disableSortable();
                
                // Tampilkan semua input tersembunyi
                document.querySelectorAll('.edit-input').forEach(input => {
                    input.style.display = 'block';
                });

                // Sembunyikan span tampilan
                document.querySelectorAll('.display-span').forEach(span => {
                    span.style.display = 'none';
                });

                document.getElementById('btnBatalEdit').style.display = 'inline-block';
                document.getElementById('btnSimpanSemua').style.display = 'inline-block';
                document.getElementById('btnTambahTabel').style.display = 'none';
                document.getElementById('btnEditTabel').style.display = 'none';
                document.getElementById('btnHapusSemua').style.display = 'none';

                aktifkanFormatUang();
                $('.tombol-hapus-datastat').show();
            }

            function batalEditFormTabel() {
                // Kembalikan semua input ke sembunyi
                document.querySelectorAll('.edit-input').forEach(input => {
                    input.style.display = 'none';
                });

                enableSortable();
                resetCloneRows();

                // Kembalikan span ke tampil
                document.querySelectorAll('.display-span').forEach(span => {
                    span.style.display = 'inline';
                });

                const form = document.getElementById('formDataStatistik');

                // Kembalikan ke route simpan (POST)
                form.action = "{{ route('admin.data_statistik_simpan', $jenis_data->id) }}";

                // Hapus input _method jika ada
                const methodInput = form.querySelector('input[name="_method"]');
                if (methodInput) {
                    methodInput.remove();
                }

                // Sembunyikan tombol simpan
                document.getElementById('btnBatalEdit').style.display = 'none';
                document.getElementById('btnSimpanSemua').style.display = 'none';
                document.getElementById('btnTambahTabel').style.display = 'inline-block';
                document.getElementById('btnEditTabel').style.display = 'inline-block';
                document.getElementById('btnHapusSemua').style.display = 'inline-block';
                
                // Aktifkan kembali DataTable
                // dataTable = $('#datable_custom').DataTable();
                $('.tombol-hapus-datastat').hide();
            }
        // EDIT LANGSUNG DI TABEL --------------------------------------------------------------------------



        // HAPUS DATA VIA AJAX  --------------------------------------------------------------------------
            // Saat tombol hapus diklik, buka modal dan simpan data
            $('#tableBody').on('click', '.tombol-hapus-datastat', function () {
                selectedKodeInput = $(this).data('kodeinput');
                selectedRoute = $(this).data('route');

                // Simpan elemen tr juga (optional)
                $('#modal-hapus').data('triggeringTr', $(this).closest('tr'));

                $('#modal-hapus').modal('show');
            });

            // Event klik tombol YA pada modal (hanya sekali tiap buka modal)
            $('#btnHapusData').off('click').on('click', function () {
                if (!selectedKodeInput || !selectedRoute) return;

                $.ajax({
                    url: selectedRoute,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.success) {
                            const row = $('#modal-hapus').data('triggeringTr');

                            // Cek apakah baris berasal dari DataTables (tbody: tableBody)
                            if (row.closest('tbody').attr('id') === 'tableBody') {
                                // dataTable.row(row).remove().draw(false);
                                row.remove();
                            }

                            cekDanTriggerTombolEdit();
                            updateNomorUrutSort();
                            updateFooterSum(); 
                            resetCloneRowsEventEdit()


                            if ($('#tableBody tr').length === 0) {
                                displayCounter = 0;      // reset nomor urut
                                formGroupIndex = 0;

                                const batalEditButton = $('#btnBatalEdit');
                                const simpanButton = $('#btnSimpanSemua');
                                if (batalEditButton.css('display') === 'inline-block' && $('#tableBody tr').length === 0) {
                                    batalEditButton.hide();  // Menyembunyikan tombol jika tidak ada baris di tabel
                                    simpanButton.hide();
                                    document.getElementById('btnTambahTabel').style.display = 'inline-block';
                                }
                            }

                            toastr.success('Data berhasil dihapus');
                        } else {
                            toastr.error('Gagal menghapus data');
                        }
                    },
                    error: function () {
                        toastr.warning('Terjadi kesalahan saat menghapus.');
                    },
                    complete: function () {
                        $('#modal-hapus').modal('hide');
                        selectedKodeInput = null;
                        selectedRoute = null;
                        $('#modal-hapus').removeData('triggeringTr');
                    }
                });
            });
         // HAPUS DATA VIA AJAX --------------------------------------------------------------------------




        // FOOTER SUM  --------------------------------------------------------------------------
            window.totalThCount = @json($totalThCount);

            function tfootTh() {
                const rowCount = $('#tableBody tr').length;
                const footerRow = $('#footerRow');
                const totalThCount = window.totalThCount || 1;

                const existingFooterTh = footerRow.find('th.footerRowSpan');
                let newTh;

                if (rowCount === 0) {
                    newTh = $('<th>', {
                        class: 'footerRowSpan',
                        colspan: totalThCount - 1,
                        text: ''
                    });
                } else {
                    newTh = $('<th>', {
                        class: 'footerRowSpan',
                        colspan: 2,
                        text: 'Total'
                    });
                }

                if (existingFooterTh.length) {
                    existingFooterTh.first().replaceWith(newTh);
                } else {
                    footerRow.prepend(newTh);
                }
            }

            function updateFooterSum() {
                const sumPerIndex = {};

                 $('#tableBody tr').each(function () {
                    $(this).find('.cell-number').each(function () {
                        const index = $(this).data('index');
                        let value = $(this).text().replace(/[^\d,-]/g, '').replace(',', '.'); // format ke angka desimal
                        value = parseFloat(value);

                        if (!isNaN(value)) {
                            if (!sumPerIndex[index]) sumPerIndex[index] = 0;
                            sumPerIndex[index] += value;
                        }
                    });
                });

                const rowCount = $('#tableBody tr').length;
                const footerRow = $('#footerRow');

                if (rowCount === 0) {
                    footerRow.find('th[data-role="footer-sum"]').remove();
                    footerRow.find('th').filter(function () {
                        return $(this).text().trim() === '-';
                    }).remove();
                } else {
                    // Data ada: update isi th[data-role="footer-sum"]
                    $('[data-role="footer-sum"]').each(function () {
                        const index = $(this).data('index');
                        const value = sumPerIndex[index] || 0;
                        $(this).text(formatRupiah(value));
                    });
                }

                tfootTh();
            }


            function formatRupiah(angka) {
                angka = parseFloat(angka);

                if (isNaN(angka)) return '0';

                // Pecah menjadi bagian bulat dan desimal, maksimal 10 digit desimal
                let [intPart, decimalPart] = angka.toFixed(10).split('.');

                // Format bagian bulat dengan tanda titik (.)
                let formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                // Hilangkan trailing zero dari desimal
                decimalPart = decimalPart.replace(/0+$/, '');

                // Gabungkan
                return decimalPart ? `${formattedInt},${decimalPart}` : formattedInt;
            }
        // FOOTER SUM  --------------------------------------------------------------------------



        // FORMAT ANGKA DESIMAL DAN RUPIAH
            // Jalankan ini setelah setiap clone
            function aktifkanFormatUang() {
                document.querySelectorAll('.money').forEach(function(input) {
                    input.removeEventListener('input', formatMoney);
                    input.removeEventListener('blur', formatBlur);
                    input.addEventListener('input', formatMoney);
                    input.addEventListener('blur', formatBlur);
                });
            }

            function formatMoney(e) {
                let value = this.value.replace(/[^0-9,]/g, '');
                let parts = value.split(',');

                // Format ribuan
                let number = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                this.value = parts[1] !== undefined ? number + ',' + parts[1] : number;

                // Ambil nilai numerik asli
                const cleanVal = value.replace(/\./g, '').replace(',', '.');
                const floatVal = parseFloat(cleanVal);

                // Update nilai ke input hidden di baris yang sama
                const hiddenInput = this.closest('td')?.querySelector('.rupiahasli');
                if (hiddenInput) {
                    hiddenInput.value = isNaN(floatVal) ? '' : floatVal;
                }
            }

            function formatBlur(e) {
                let val = this.value.replace(/[^0-9,]/g, '');
                if (val) {
                    let parts = val.split(',');
                    let number = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    this.value = number + (parts[1] !== undefined ? ',' + parts[1] : '');
                }
            }



        // VERIFIKASI
        $(".tombol-verifikasi").click(function () {
            var id = $(this).data('id');

            $("#id_verifikasi").val(id);
            $("#modal-verifikasi").modal('show');
        });

        // BATAL VERIFIKASI
        $(".tombol-batal-verifikasi").click(function () {
            var id = $(this).data('id');
            var uuid = $(this).data('uuid');
            var name = $(this).data('name');

            $("#id_verifikasi_batal").val(id);
            $("#uuid_jenis_data_batal").val(uuid);
            $("#nama_jenis_data").html(name);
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

        $('#tombol-tambah-definisi').click(function() {
            var route = $(this).data('route');
            var uuid = $(this).data('uuid');

            $('#form-tambah-definisi').attr('action', route);
            $('#tambah-definisi').modal('show');
        });

        // $("#form-grafik").submit(function(e) {
        //     $("#icon-submit").attr("class", 'fa fa-spinner fa-spin');
        //     $("#btn-submit").attr("disabled", true);
        //     return true;
        // });

        // bar chart
        {{--
            let grafik = {!! json_encode($grafik) !!};
            let nama = {!! json_encode($label) !!};

            let morrislabel = {!! json_encode($morrislabel) !!};
            let morris = {!! json_encode($datamorris) !!};

            let color_random = {!! json_encode($color_random) !!};
        --}}

        // console.log(color_random);
    </script>
    
    {{-- <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/morris-data-ku.js') }}"></script>
    <script src="{{ asset('assets/dist/js/chartjs-grafik-ku.js') }}"></script> --}}

    <script src="{{ asset('assets/axios.js') }}"></script>

    <script>

        $(".tabel-data").DataTable();

        $("#form-tambah").submit(function(e) {
            $("#btn-simpan").attr("disabled", true);
        });
        $("#form-edit").submit(function(e) {
            $("#btn-update").attr("disabled", true);
        });

        // EDIT DEFINISI OPERASIONAL
        $(document).on('click', '.tombol-edit-definisi', function() {
            var route = $(this).data('route');
            var uuid = $(this).data('uuid');

            axios.post('{{ route('admin.definisi_operasional_edit') }}', {
                    id: uuid
                })
                .then(function(response) {
                    let data = response.data;

                    $('#form-edit-definisi').attr('action', route);
                    $('#edit-definisi').modal('show');

                    $('#variabel').val(data.variabel).change();
                    $('#definisi_operasional').val(data.definisi_operasional).change();
                    $('#attribute_id_edit').val(data.attribute_id).change();
                });
        });

        // EDIT GRAFIK
        // $('#tombol-edit-set-grafik').click(function() {
        //     var route = $(this).data('route');
        //     var uuid = $(this).data('uuid');

        //     axios.post('{{ route('admin.data_statistik_edit_grafik') }}', {
        //             id: uuid
        //         })
        //         .then(function(response) {
        //             let data = response.data;

        //             $('#form-edit-grafik').attr('action', route);
        //             $('#edit-setting-grafik').modal('show');

        //             $('#nama_label').val(data.nama_label).change();
        //             $('#dataset').val(data.dataset).change();
        //         });
        // });
    </script>
@endpush
