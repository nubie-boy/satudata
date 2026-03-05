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
                        <a href="{{ route('admin.rendukIndex') }}" class="btn btn-default btn-icon left-icon"> <i class="fa fa-arrow-circle-left"></i>
                            Kembali
                        </a>

                        @if ($renduk->status_verifikasi == "walidata" AND count($renduk->verifikasi->where('verifikator', 'bps')->where('status_verifikasi', 'Sudah Verifikasi')) <= 0 AND $renduk->status_publish == 0)
                            <button type="button" data-id="{{ $renduk->id }}" class="btn btn-primary btn-icon left-icon tombol-verifikasi"> <i class="fa fa-edit"></i>
                                Verifikasi
                            </button>
                        @endif

                        @if ($renduk->status_verifikasi != "walidata" AND $formVerifikasi->where('verifikator', 'BPS')->first() == NULL AND $formVerifikasi->where('verifikator', 'Walidata')->first() != NULL)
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
                            <form id="formData" method="POST" action="{{ route('admin.rendukSimpan') }}">
                            @csrf

                            <input type="hidden" name="_method" id="formMethod" value="POST">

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
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body">
                                            @foreach ($data as $item)
                                                <tr class="row-lama">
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
                                                        {{-- TEXT MODE --}}
                                                        <span class="text-view">{{ $item->klasifikasi_data }}</span>

                                                        {{-- EDIT MODE --}}
                                                        <select name="klasifikasi_data_edit[]" class="form-control input-edit" style="display:none">
                                                            <option value="Terbuka"  {{ $item->klasifikasi_data == 'Terbuka' ? 'selected' : '' }}>Terbuka</option>
                                                            <option value="Terbatas" {{ $item->klasifikasi_data == 'Terbatas' ? 'selected' : '' }}>Terbatas</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        {{ $item->satuan }}
                                                        <input type="hidden" class="form-control" name="satuan_edit[]" value="{{ $item->satuan }}">
                                                    </td>
                                                    <td align="center">
                                                        {{ str_replace('.', ',', $item->nilai_2025) }}
                                                        <input type="hidden" class="form-control" step="0.01" name="nilai_2025_edit[]" value="{{ $item->nilai_2025 }}">
                                                    </td>
                                                    <td align="center">
                                                        <button type="button"
                                                            class="btn btn-danger btn-xs btn-hapus-db"
                                                            style="display: none"
                                                            data-id="{{ $item->id }}">
                                                            <i class="fa fa-trash"></i> Hapus
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                        {{-- TEMPLATE CLONE --}}
                                        <tbody id="table-body-clone" style="display:none;">
                                            <tr class="row-clone">
                                                <td class="row-no"></td>

                                                <td><input type="text" class="form-control" name="nama_data[]" disabled></td>
                                                <td><input type="text" class="form-control" name="produsen_data[]" disabled></td>
                                                <td>
                                                    <select name="klasifikasi_data[]" class="form-control" disabled>
                                                        <option value="" selected disabled>-Pilih-</option>
                                                        <option value="Terbuka">Terbuka</option>
                                                        <option value="Terbatas">Terbatas</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control" name="satuan[]" disabled></td>
                                                <td><input type="number" class="form-control" step="0.01" name="nilai_2025[]" disabled></td>

                                                <td align="center">
                                                    <button type="button" class="btn btn-danger btn-icon left-icon btn-xs btn-hapus-row">
                                                        <i class="fa fa-trash"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                        {{-- TEMPLATE CLONE --}}

                                        <tfoot id="foot_focus">
                                            <tr>
                                                <th colspan="6"></th>
                                                <th style="text-align: center;">
                                                    <button type="button" id="btnTambahTabel" class="btn btn-primary btn-sm" style="margin-top: 2px;">
                                                        <i class="fa fa-plus-square"></i> Tambah Data
                                                    </button>

                                                    @if ($data->count() > 0)
                                                        <button type="button" id="btnEditTabel" class="btn btn-info btn-sm"> <i class="fa fa-edit"></i> Edit Data
                                                        </button>
                                                    @endif

                                                    <button type="button" id="btnBatalEdit" class="btn btn-dark btn-sm" style="display:none;">
                                                        <i class="fa fa-times-circle"></i> Batal Edit
                                                    </button>


                                                    <button type="button" id="btnBatalTambah" class="btn btn-dark btn-sm" style="display: none; margin-top: 2px;">
                                                        <i class="fa fa-times-circle"></i> Batal Tambah
                                                    </button>

                                                    <br>
                                                    <div style="margin-top: 2px;">
                                                        <button type="button" id="btnSimpanSemua" class="btn btn-success btn-sm" style="display: none;">
                                                            <i class="fa fa-save"></i> Simpan
                                                        </button>

                                                        @if ($data->count() > 0)
                                                            <button type="button" data-toggle="modal" data-target="#modal-hapus-semua" id="btnHapusSemua" class="btn btn-danger btn-sm">
                                                                <i class="fa fa-trash"></i> Hapus Semua Data
                                                            </button>
                                                        @endif
                                                    </div>
                                                </th>
                                            </tr>
                                        </tfoot>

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


@include('admin.renduk.hapus')
@include('admin.renduk.hapus-semua')
@include('admin.renduk.modal-verifikasi')
@include('admin.renduk.modal-batal-verifikasi')

@endsection

@push('script')    
    @if (Session::has('foot_focus')) 
        <script>
            window.location.hash = '#foot_focus';
        </script>
    @endif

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

    <script>
        document.getElementById('btnTambahTabel').addEventListener('click', function() {
            document.querySelectorAll('.row-lama').forEach(function(row) {

                row.querySelectorAll('input, select, textarea').forEach(function(el) {
                    el.disabled = true;
                });

            });

        });

        function enableOldRows() {
            document.querySelectorAll('.row-lama input, .row-lama select').forEach(function(el) {
                el.disabled = false;
            });
        }

        const form        = $('#formData');
        const formMethod  = $('#formMethod');

        const actionSimpan = "{{ route('admin.rendukSimpan') }}";
        const actionUpdate = "{{ route('admin.rendukUpdate') }}";

        let modeTambah = false;
        let modeEdit = false;


        function cekModeTambah(){
            let jumlahClone = $('#table-body .row-clone').length;

            if(jumlahClone > 0){
                $('#btnBatalTambah').show();
                $('#btnSimpanSemua').show();
                $('#btnHapusSemua').hide();
                $('#btnEditTabel').hide();
            }else{
                $('#btnBatalTambah').hide();
                $('#btnSimpanSemua').hide();
                $('#btnHapusSemua').show();
                $('#btnEditTabel').show();
                tampilkanHapusDB(false);
                modeTambah = false;

                enableOldRows();
            }
        }


        // ======================
        // TAMBAH FORM
        // ======================
        $('#btnTambahTabel').click(function(){
            modeTambah = true;
            modeEdit   = false;

            let clone = $('#table-body-clone tr').clone();

            tampilkanHapusDB(true);

            clone.find('input, select').prop('disabled', false);

            $('#table-body').append(clone);

            form.attr('action', actionSimpan);
            formMethod.val('POST');


            updateNomor();

            cekModeTambah(); // <<< penting
        });

        // ======================
        // BATAL TAMBAH
        // ======================
        $('#btnBatalTambah').click(function(){
            modeTambah = false;
            
            enableOldRows();
            batalTambahForm();
            tampilkanHapusDB(false); 
        });

        function batalTambahForm(){
            $('#table-body .row-clone').remove();

            updateNomor();
            cekModeTambah();
        }

        // ======================
        // VALIDASI TAMBAH
        // ======================
        function validasiTambah(){

            let valid = true;

            let rows = $('#table-body .row-clone');

            if(rows.length === 0){
                alert('Tambahkan minimal 1 data dulu');
                return false;
            }

            rows.each(function(){

                let row = $(this);

                // hapus error lama
                row.find('.invalid-feedback').remove();
                row.find('input,select').removeClass('is-invalid');

                function setError(el, msg){
                    valid = false;

                    el.addClass('is-invalid');
                    el.after(`<div class="invalid-feedback">${msg}</div>`);
                }

                let nama   = row.find('[name="nama_data[]"]');
                let prod   = row.find('[name="produsen_data[]"]');
                let klas   = row.find('[name="klasifikasi_data[]"]');
                let satuan = row.find('[name="satuan[]"]');
                let nilai  = row.find('[name="nilai_2025[]"]');

                if(!nama.val())   setError(nama, 'Nama data wajib diisi');
                if(!prod.val())   setError(prod, 'Produsen wajib diisi');
                if(!klas.val())   setError(klas, 'Pilih klasifikasi');
                if(!satuan.val()) setError(satuan, 'Satuan wajib diisi');

                /*
                if(!nilai.val()){
                    setError(nilai, 'Nilai wajib diisi');
                } else if(isNaN(nilai.val())){
                    setError(nilai, 'Harus angka');
                }
                */

            });

            return valid;
        }



        // ======================
        // EDIT FORM
        // ======================

        $('#btnEditTabel').click(function(){

            modeEdit   = true;
            modeTambah = false;

            tampilkanHapusDB(true);

            form.attr('action', actionUpdate);
            formMethod.val('PUT');

            $('.text-view').hide();
            $('.input-edit').show();

            $('#table-body tr').each(function(){

                let td = $(this).find('td');

                ubahJadiInput(td.eq(1), 'nama_data_edit[]');
                ubahJadiInput(td.eq(2), 'produsen_data_edit[]');
                ubahJadiInput(td.eq(4), 'satuan_edit[]');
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
                    name="${name}" 
                    value="${value}">
            `);
        }



        function toggleTombolEdit(status){

            if(status){
                $('#btnEditTabel').hide();
                $('#btnTambahTabel').hide();
                $('#btnHapusSemua').hide();

                $('#btnSimpanSemua').show();
                $('#btnBatalEdit').show();
            }else{
                $('#btnEditTabel').show();
                $('#btnTambahTabel').show();
                $('#btnHapusSemua').show();

                $('#btnSimpanSemua').hide();
                $('#btnBatalEdit').hide();
            }
        }


        // ======================
        // BATAL EDIT
        // ======================
        $('#btnBatalEdit').click(function(){

            modeEdit = false;

            tampilkanHapusDB(false); 

            form.attr('action', actionSimpan);
            formMethod.val('POST');

            $('.text-view').show();
            $('.input-edit').hide();


            $('#table-body tr').each(function(){

                let td = $(this).find('td');

                restoreCell(td.eq(1), 'nama_data_edit[]');
                restoreCell(td.eq(2), 'produsen_data_edit[]');
                restoreCell(td.eq(3), 'klasifikasi_data_edit[]');
                restoreCell(td.eq(4), 'satuan_edit[]');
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
        // HAPUS ROW
        // ======================
        $(document).on('click', '.btn-hapus-row', function(){
            $(this).closest('tr').remove();

            updateNomor();

            cekModeTambah(); // <<< auto hide kalau kosong
        });



        // ======================
        // SIMPAN
        // ======================
        $('#btnSimpanSemua').click(function(){
            if(modeTambah){
                if(!validasiTambah()) return;
            }

            if(modeEdit){
                $('#formData').submit();
                return;
            }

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


        // ======================
        // HAPUS ROW DB
        // ======================
        function tampilkanHapusDB(show){
            if(show){
                $('.btn-hapus-db').show();
            }else{
                $('.btn-hapus-db').hide();
            }
        }

        let hapusId  = null;
        let hapusRow = null;
        let urlTemplate = "{{ route('admin.rendukHapus', ':id') }}";

        $(document).on('click', '.btn-hapus-db', function(){
            hapusId  = $(this).data('id');
            hapusRow = $(this).closest('tr');

            $('#modalHapusData').modal('show');
        });

        $('#btnKonfirmasiHapus').click(function(){
            if(!hapusId) return;
            let url = urlTemplate.replace(':id', hapusId);

            $.ajax({
                url: url,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(){

                    hapusRow.remove();   // 🔥 hilang tanpa reload
                    updateNomor();

                    $('#modalHapusData').modal('hide');

                    hapusId  = null;
                    hapusRow = null;

                    toastr.success('Data berhasil dihapus');
                },
                error: function(){
                    toastr.success('Data gagal dihapus');
                }
            });
        });

    </script>
  
@endpush