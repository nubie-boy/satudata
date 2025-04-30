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

        .custom-btn {
            padding: 3px 10px !important;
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
                <h5 class="txt-dark">Data Statistik <u>{{ Auth::user()->skpd->nama_skpd }}</u> <br>
                    {{ $jenis_data->jenis_data }}</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li><span>Data Statistik</span></li>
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
                            <a href="{{ route('user.index') }}" class="btn btn-info btn-icon left-icon"> <i
                                    class="fa fa-arrow-circle-left"></i>
                                Kembali
                            </a>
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
                                                        {{ $item->pertanyaan }}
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
                                                    <td>{{ $item->jawaban_4 }}</td>
                                                    <td>{{ $item->jawaban_5 }}</td>
                                                    <td>{{ $item->jawaban_6 }}</td>
                                                @endforeach
                                            </tr>
                                            <tr align="center">
                                                <th class="bg-primary">Walidata</th>
                                                @foreach ($formVerifikasi->where('verifikator', 'Walidata') as $item)
                                                    <td>{{ $item->jawaban_1 }}</td>
                                                    <td>{{ $item->jawaban_2 }}</td>
                                                    <td>{{ $item->jawaban_3 }}</td>
                                                    <td>{{ $item->jawaban_4 }}</td>
                                                    <td>{{ $item->jawaban_5 }}</td>
                                                    <td>{{ $item->jawaban_6 }}</td>
                                                @endforeach
                                            </tr>
                                            <tr align="center">
                                                <th class="bg-primary">BPS</th>
                                                @foreach ($formVerifikasi->where('verifikator', 'BPS') as $item)
                                                    <td>{{ $item->jawaban_1 }}</td>
                                                    <td>{{ $item->jawaban_2 }}</td>
                                                    <td>{{ $item->jawaban_3 }}</td>
                                                    <td>{{ $item->jawaban_4 }}</td>
                                                    <td>{{ $item->jawaban_5 }}</td>
                                                    <td>{{ $item->jawaban_6 }}</td>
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

                        @if ($jenis_data->status_verifikasi == "produsen data")
                            <div style="text-align: right;">
                                <a href="{{ route('user.jenis_data_edit', $jenis_data->uuid) }}"
                                    class="btn btn-success btn-sm btn-icon left-icon"> <i class="fa fa-edit"></i>
                                    Edit Metadata
                                </a>
                            </div>
                        @endif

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

                <div class="panel panel-default border-panel card-view" id="tries">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Data Statistik</h6>
                        </div>

                        <div style="text-align: right;">
                            @if ($jenis_data->status_verifikasi == "produsen data")
                                <a href="{{ route('user.data_statistik_tambah', $jenis_data->uuid) }}"
                                    class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                                    Tambah Data
                                </a>
                            @endif

                            {{-- @if (($cek_tipe_data_attr->get('skpd') || $cek_tipe_data_attr->get('kecamatan') || $cek_tipe_data_attr->get('kelurahan')) && $count_data_stat <= 0)
                                <a href="{{ route('user.muatDataTipe', $jenis_data->uuid) }}"
                                    class="btn btn-dark btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                                    Muat Data
                                </a>
                            @endif --}}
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
                                        <tbody>
                                            @foreach ($result as $key => $item)
                                                <tr align="center">
                                                    <td>{{ $key + 1 }}</td>
                                                    @foreach ($item['raw_inputs'] as $index => $dataInput)
                                                        <td>
                                                            @if ($dataInput['tipe_data'] == 'number')
                                                                {{ $dataInput['value'] !== null && $dataInput['value'] !== ' ' ? format_rupiah($dataInput['value']) : '' }}
                                                            @else
                                                                {{ $dataInput['value'] }}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                    <td>

                                                    @if ($jenis_data->status_verifikasi == "produsen data")
                                                        <a href="{{ route('user.data_statistik_edit', [$jenis_data->uuid, $item['kode_input']]) }}"
                                                            class="btn btn-success btn-icon left-icon btn-xs"><i
                                                                class="fa fa-edit"></i>Edit</a>

                                                        <button type="button"
                                                            class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus"
                                                            data-route="{{ route('user.data_statistik_hapus', $item['kode_input']) }}"
                                                            data-name="Data Statistik"><i
                                                                class="fa fa-trash"></i>Hapus</button>
                                                    @endif
                                                    
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                @foreach ($sum as $index => $value)
                                                    @if (isset($tipeDataKolom[$index]) && $tipeDataKolom[$index] === 'number')
                                                        <th>{{ format_rupiah($value) }}</th>
                                                    @else
                                                        <th>-</th>
                                                    @endif
                                                @endforeach
                                            </tr>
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

                <div class="panel panel-default border-panel card-view" id="div_definisi">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Definisi Operasional</h6>
                        </div>


                        {{-- @if ($jenis_data->status_verifikasi == "produsen data")
                            <div style="text-align: right;">
                                <button type="button" id="tombol-tambah-definisi" data-route="{{ route('user.definisi_operasional_simpan', $jenis_data->id) }}" class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                                    Tambah data
                                </button>
                            </div>
                        @endif --}}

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

                                                    @if ($jenis_data->status_verifikasi == "produsen data")
                                                        <button type="button" data-route="{{ route('user.definisi_operasional_update', [$item->uuid, $jenis_data->id]) }}" data-uuid="{{ $item->uuid }}" class="btn btn-success btn-xs btn-icon left-icon tombol-edit-definisi"> <i class="fa fa-edit"></i>
                                                            Edit
                                                        </button>

                                                        {{-- <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus" data-route="{{ route('user.definisi_operasional_hapus', $item->uuid) }}" data-name="Definisi Operasional">
                                                            <i class="fa fa-trash"></i> Hapus
                                                        </button> --}}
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

                @include('user.data-statistik.modal-tambah-definisi')
                @include('user.data-statistik.modal-edit-definisi')
                @include('user.data-statistik.modal-edit-catatan')

                {{-- <div class="panel panel-default border-panel card-view" id="triesGrafik">
                    <div class="panel-heading">
                        <div class="pull-left">
                            @if ($grafik || $label || $datagrafik)
                                <btutton type="button" id="tombol-edit-set-grafik"
                                    data-route="{{ route('user.data_statistik_update_grafik', $datagrafik->uuid) }}"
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

                {{-- @include('user.data-statistik.modal-setting-grafik')
                @include('user.data-statistik.modal-edit-setting-grafik') --}}


                {{-- @if ($grafik || $label)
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

    @if (Session::has('autofocusGrafik')) 
        <script>
            window.location.hash = '#triesGrafik';
        </script>
    @endif

    <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js') }}"></script>

    <script>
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

        // EDIT CATATAN
        $('.tombol-edit-catatan').click(function() {
            var uuid = $(this).data('uuid');

            axios.post('{{ route('user.editCatatan') }}', {
                    id: uuid
                })
                .then(function(response) {
                    let data = response.data;

                    $('#edit-catatan').modal('show');

                    $('#catatan').val(data.catatan);
                });
        });


        // EDIT DEFINISI OPERASIONAL
        $('.tombol-edit-definisi').click(function() {
            var route = $(this).data('route');
            var uuid = $(this).data('uuid');

            axios.post('{{ route('user.definisi_operasional_edit') }}', {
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

            axios.post('{{ route('user.data_statistik_edit_grafik') }}', {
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
