@extends('layouts.admin')
@push('css')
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

        /* #form-wrapper {
            padding: 10px;
        } */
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
                    <li><span>Jenis Data</span< /li>
                    <li class="active"><span>Statistik</span< /li>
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
                            <button type="button" onclick="tambahForm()"
                                class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                                Tambah Data
                            </button>

                            @if (($cek_tipe_data_attr->get('skpd') || $cek_tipe_data_attr->get('kecamatan') || $cek_tipe_data_attr->get('kelurahan')))
                                <a href="{{ route('admin.muatDataTipe', $jenis_data->uuid) }}"
                                    class="btn btn-dark btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                                    Muat Data
                                </a>
                            @endif

                            <button type="button" id="toggleTombol" style="display: none" onclick="triggerSimpan()"
                                class="btn btn-success btn-icon left-icon"> <i class="fa fa-save"></i>
                                Simpan
                            </button>

                            <button type="button" id="hapusSemuaForm" onclick="hapusSemuaForm()" style="display: none"
                                class="btn btn-danger btn-icon left-icon"> <i class="fa fa-trash"></i>
                                Hapus Semua Form
                            </button>
                            <p id="jumlahForm" class="mt-2 text-info">Jumlah Form: 0</p>

                        </div>
                        <div class="clearfix"></div>
                    </div>


                    {{-- FORM UNTUK DI CLONE --}}
                    <div id="form-template" style="display: none">
                        <div class="form-template" style="background-color: gainsboro; padding: 10px;">
                            @foreach ($jenis_data->data_attribute as $attribute)
                                @if ($attribute->tipe_data == 'pilihan')
                                    <div class="form-group">
                                        <label class="control-label mb-5 text-left">{{ $attribute->nama_attribute }}</label>
                                    </div>


                                    @foreach ($attribute->attribute_detail as $item)
                                        <div class="form-group">
                                            <label
                                                class="control-label mb-5 text-left">{{ $item->detail_attribute }}</label>
                                            <input type="hidden" name="attribute_id[]"
                                                value="{{ $attribute->id }}">
                                            <input type="hidden" name="attribute_detail_id[]"
                                                value="{{ $item->id }}">
                                            
                                            @if ($item->tipe_data == 'number')
                                                <input type="text" class="form-control money" required>
                                                <input type="hidden" class="form-control rupiahasli" name="input[]" required>
                                            @else
                                                <input type="text" class="form-control" name="input[]" required>
                                            @endif

                                            {{-- UNTUK MENGHITUNG JUMLAH FORM KETIKA SIMPAN DATA --}}
                                            <input type="hidden" name="form_group[]" value="0">
                                        </div>
                                    @endforeach

                                @else
                                    <div class="form-group">
                                        <label class="control-label mb-5 text-left">{{ $attribute->nama_attribute }}</label>
                                        <input type="hidden" name="attribute_id[]" value="{{ $attribute->id }}">
                                        <input type="hidden" name="attribute_detail_id[]" value="">
                                        
                                        @if ($attribute->tipe_data == 'number')
                                            <input type="text" class="form-control money" required>
                                            <input type="hidden" class="form-control rupiahasli" name="input[]" required>
                                        @else
                                            <input type="text" class="form-control" name="input[]" required>
                                        @endif


                                        {{-- UNTUK MENGHITUNG JUMLAH FORM KETIKA SIMPAN DATA --}}
                                        <input type="hidden" name="form_group[]" value="0">
                                            
                                    </div>
                                @endif
                            @endforeach

                            <div class="form-group" style="margin-top: 10px">
                                <button type="button" class="btn btn-danger btn-sm" onclick="hapusForm(this)">Hapus</button>
                            </div>

                            <hr style="height: 2px; background-color: #ffffff; border: none; margin-bottom: 2px; margin-top: 0px;">
                        </div>
                    </div>


                    <div class="form-wrap form-scroll-wrapper mt-10">
                            <form action="{{ route('admin.data_statistik_simpan', $jenis_data->id) }}" method="POST" class="form-inline">
                            @csrf
                            <div class="form-block" id="form-wrapper"></div>

                            <button type="submit" id="btnSimpan" style="display: none" class="btn btn-success">Simpan</button>
                        </form>
                    </div>

                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="datable_1" class="table table-bordered table-striped display">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th
                                                    {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>
                                                    No</th>
                                                @foreach ($jenis_data->data_attribute as $item)
                                                    <th
                                                        @if ($item->set_colspan && $item->set_colspan > 0) colspan="{{ $item->set_colspan }}" @elseif ($jenis_data->globalRowSpan > 0) rowspan="2" @endif>
                                                        {{ $item->nama_attribute }}</th>
                                                @endforeach
                                                <th
                                                    {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>
                                                    Aksi</th>
                                            </tr>

                                            @if ($jenis_data->globalRowSpan > 0)
                                                <tr>
                                                    @foreach ($jenis_data->data_attribute as $key => $attribute)
                                                        {{-- @if ($attribute->colspan > 0) --}}
                                                        @foreach ($attribute->attribute_detail as $item)
                                                            <th>{{ $item->detail_attribute }}</th>
                                                        @endforeach
                                                        {{-- @endif --}}
                                                    @endforeach
                                                </tr>
                                            @endif

                                        </thead>

                                        <tbody id="tableBody">
                                            @foreach ($result as $key => $item)
                                                <tr align="center">
                                                    <td>{{ $key + 1 }}</td>
                                                    @foreach (explode('--', $item['input']) as $input)
                                                        <td>
                                                            @if (is_numeric($input))
                                                                {{ format_rupiah($input) }}
                                                            @else
                                                                {{ $input ? $input : '' }}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                    <td>
                                                        <a href="{{ route('admin.data_statistik_edit', [$jenis_data->uuid, $item['kode_input']]) }}"
                                                            class="btn btn-success btn-icon left-icon btn-xs"><i
                                                                class="fa fa-edit"></i>Edit</a>

                                                        <button type="button"
                                                            class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus"
                                                            data-route="{{ route('admin.data_statistik_hapus', $item['kode_input']) }}"
                                                            data-name="Data Statistik"><i
                                                                class="fa fa-trash"></i>Hapus</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Total</th>
                                                @if ($sum != null)
                                                    @foreach ($sum as $jumlah)
                                                        <th>{{ $jumlah }}</th>
                                                    @endforeach
                                                @else
                                                    <th></th>
                                                @endif
                                                <th></th>
                                            </tr>

                                            {{-- @for ($i = 0; $i <= $result->count() ; $i++)
                                            <th></th>
                                            @endfor --}}
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <br><br>
                            <div style="margin-bottom: 5px;">
                                <button class="btn btn-success btn-icon left-icon custom-btn tombol-edit-catatan" data-uuid="{{ $jenis_data->uuid }}"><i class="fa fa-edit" ></i>Edit Catatan</button>
                            </div>

                            <div style="color: black; word-wrap: break-word; white-space: normal;">
                                <span style="font-weight: bold;">Catatan :</span> <br>
                                <span style="text-align: justify;">{{ $jenis_data->catatan }}</span>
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

                @include('admin.data-statistik.modal-tambah-definisi')
                @include('admin.data-statistik.modal-edit-definisi')
                @include('admin.data-statistik.modal-edit-catatan')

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

            </div>
            <!-- /Col -->
        </div>
        <!-- /Row -->
    </div>


    @include('layouts.modal-hapus')
    @include('admin.walidata.modal-verifikasi')
    @include('admin.walidata.modal-batal-verifikasi')
@endsection

@push('script')
    @if (Session::has('autofocus')) 
        <script>
            window.location.hash = '#tries';
        </script>
    @endif

    @if (Session::has('def_focus')) 
        <script>
            window.location.hash = '#div_definisi';
        </script>
    @endif

    <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js') }}"></script>

    <script>
        // $(function () {
        //     $("#modal-verifikasi").modal('show');
        // })

        function hapusSemuaForm() {
            const wrapper = document.getElementById('form-wrapper');
            const semuaForm = wrapper.querySelectorAll('.form-template');

            if (confirm('Yakin ingin menghapus semua form?')) {
                wrapper.innerHTML = ''; // hapus semua isi form-wrapper
                updateJumlahForm();     // update jumlah form di tampilan
            }
        }


        function updateJumlahForm() {
            const count = document.querySelectorAll('#form-wrapper .form-template').length;
            document.getElementById('jumlahForm').textContent = `Jumlah Form: ${count}`;

            // document.getElementById('count_form').value = count;
            
            // TOMBOL TRIGGER SIMPAN
            const tombol = document.getElementById('toggleTombol');
            if (count > 0) {
                tombol.style.display = 'inline-block';
            } else {
                tombol.style.display = 'none';
            }

            // TOMBOL HAPUS SEMUA FORM
            const tombol_hapus = document.getElementById('hapusSemuaForm');
            if (count > 0) {
                tombol_hapus.style.display = 'inline-block';
            } else {
                tombol_hapus.style.display = 'none';
            }
        }

        function triggerSimpan() {

            if (confirm('Yakin ingin menyimpan data?')) {
                document.getElementById('btnSimpan').click();
            }
        }

        function tambahForm() {
            const template = document.querySelector('#form-template .form-template');
            const wrapper = document.getElementById('form-wrapper');
            const clone = template.cloneNode(true);

            if (!template || !wrapper) {
                console.error('Template atau wrapper tidak ditemukan!');
                return;
            }
            // Kosongkan semua input yang bukan hidden
            clone.querySelectorAll('input').forEach(input => {
                if (input.type !== 'hidden') input.value = '';
            });

            // Tentukan nomor form ke-n
            const formIndex = document.querySelectorAll('#form-wrapper .form-template').length;

            // Update form_group di clone
            clone.querySelectorAll('input[name="form_group[]"]').forEach(input => {
                input.value = formIndex;
            });

            wrapper.appendChild(clone);
            aktifkanFormatUang();
            updateJumlahForm();

            // Scroll otomatis ke kanan
            // wrapper.parentElement.scrollLeft = wrapper.scrollWidth;
        }

        function hapusForm(button) {
            const block = button.closest('.form-template');
            const allForms = document.querySelectorAll('#form-wrapper .form-template');

            // Hapus form block
            if (confirm('Yakin ingin menghapus data ini?')) {
                block.remove();
                updateJumlahForm();
            }
        }




        // FORMAT ANGKA DESIMAL DAN RUPIAH
        function aktifkanFormatUang() {
            document.querySelectorAll('.money').forEach(function(input) {
                // Hindari duplikasi event listener
                input.removeEventListener('input', formatMoney);
                input.removeEventListener('blur', formatBlur);
                input.addEventListener('input', formatMoney);
                input.addEventListener('blur', formatBlur);
            });
        }

        function formatMoney() {
            let value = this.value.replace(/[^0-9,]/g, '');
            let parts = value.split(',');

            let number = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            this.value = parts[1] !== undefined ? number + ',' + parts[1] : number;

            const cleanVal = value.replace(',', '.'); // ubah koma ke titik
            const floatVal = parseFloat(cleanVal);

            const hiddenInput = this.closest('div')?.querySelector('.rupiahasli');
            if (hiddenInput) {
                hiddenInput.value = isNaN(floatVal) ? '' : floatVal;
            }
        }

        function formatBlur() {
            let val = this.value.replace(/[^0-9,]/g, '');
            if (val) {
                let parts = val.split(',');
                let number = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                this.value = number + (parts[1] !== undefined ? ',' + parts[1] : '');
            }
        }



         // EDIT CATATAN
         $('.tombol-edit-catatan').click(function() {
            var uuid = $(this).data('uuid');

            axios.post('{{ route('admin.editCatatan') }}', {
                    id: uuid
                })
                .then(function(response) {
                    let data = response.data;

                    $('#edit-catatan').modal('show');

                    $('#catatan').val(data.catatan);
                });
        });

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

        $("#form-grafik").submit(function(e) {
            $("#icon-submit").attr("class", 'fa fa-spinner fa-spin');
            $("#btn-submit").attr("disabled", true);
            return true;
        });

        // bar chart
        let grafik = {!! json_encode($grafik) !!};
        let nama = {!! json_encode($label) !!};

        let morrislabel = {!! json_encode($morrislabel) !!};
        let morris = {!! json_encode($datamorris) !!};

        let color_random = {!! json_encode($color_random) !!};

        // console.log(color_random);
    </script>
    <script src="{{ asset('assets/dist/js/morris-data-ku.js') }}"></script>
    <script src="{{ asset('assets/dist/js/chartjs-grafik-ku.js') }}"></script>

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
        $('.tombol-edit-definisi').click(function() {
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
                });
        });

        // EDIT GRAFIK
        $('#tombol-edit-set-grafik').click(function() {
            var route = $(this).data('route');
            var uuid = $(this).data('uuid');

            axios.post('{{ route('admin.data_statistik_edit_grafik') }}', {
                    id: uuid
                })
                .then(function(response) {
                    let data = response.data;

                    $('#form-edit-grafik').attr('action', route);
                    $('#edit-setting-grafik').modal('show');

                    $('#nama_label').val(data.nama_label).change();
                    $('#dataset').val(data.dataset).change();
                });
        });
    </script>
@endpush
