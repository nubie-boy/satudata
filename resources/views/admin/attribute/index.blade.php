@extends('layouts.admin')
@push('css')
    <style>
        table thead tr th {
            text-align: center;
            color: white !important;
        }

        .drag-handle {
            cursor: move;
        }
    </style>
@endpush
@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Data Variabel</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li><span>Jenis Data</span</li>
            <li class="active"><span>Variabel</span</li>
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
                        <a href="{{ route('admin.jenis_data') }}" class="btn btn-default btn-icon left-icon"> <i class="fa fa-arrow-circle-left"></i>
                            Kembali
                        </a>
                        @if ($data->count() > 0)
                             <a href="{{ route('admin.data_statistik', $jenis_data->uuid) }}" class="btn btn-info btn-icon left-icon"><i class="fa fa-bar-chart"></i>Data Statistik</a>                            
                        @endif
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table table-striped display">
                                    <tr>
                                        <th>Judul Data</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->jenis_data }}</td>
                                    </tr>
                                    <tr>
                                        <th>SKPD</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->skpd->nama_skpd }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tahun</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->tahun }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <button type="button" data-toggle="modal" data-target="#modal-tambah" class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                            Tambah Data Variabel
                        </button>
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
                                            <th>#</th>
                                            <th>No</th>
                                            <th>Nama Variabel</th>
                                            <th>Tipe Data</th>
                                            {{-- <th>Rowspan</th>
                                            <th>Colspan</th> --}}
                                            <th>Sub Variabel</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        @if ($data)
                                            @foreach ($data as $item)
                                                <tr data-nomor-urut="{{ $item->id }}">
                                                    <td style="vertical-align: top" class="drag-handle" align="center">
                                                        <i class="fa fa-bars"></i>
                                                    </td>
                                                    <td style="vertical-align: top" align="center" class="no-urut-sort">1</td>
                                                    <td style="vertical-align: top">{{ $item->nama_attribute }}</td>
                                                    <td style="vertical-align: top" align="center">
                                                        @if ($item->tipe_data == 'pilihan')
                                                            sub variabel
                                                        @else
                                                            {{ $item->tipe_data }}
                                                        @endif
                                                    </td>
                                                    {{-- <td style="vertical-align: top" align="center">{{ $item->rowspan }}</td>
                                                    <td style="vertical-align: top" align="center">{{ $item->colspan }}</td> --}}
                                                    <td style="vertical-align: top">
                                                        @if ($item->tipe_data == 'pilihan')
                                                            <button type="button" data-toggle="modal" data-target="#modal-tambah-detail{{ $item->id }}" class="btn btn-primary btn-icon left-icon btn-xs">
                                                                Tambah
                                                            </button>
                                                            @include('admin.attribute-detail.tambah')
                                                            <hr>
                                                                @if ($item->attribute_detail)
                                                                    <table width="100%" class="table display">
                                                                        @foreach ($item->attribute_detail as $detail)
                                                                            <tr>
                                                                                <th style="text-align: center;">
                                                                                    <ul class="list-icon">
                                                                                    <li>
                                                                                        <i class="fa fa-genderless text-primary"></i>
                                                                                    </li>
                                                                                    </ul>
                                                                                </th>
                                                                                <th>{{ $detail->detail_attribute }}</th>
                                                                                <th>(tipe data : {{ $detail->tipe_data }})</th>
                                                                                <td align="right">
                                                                                    <button type="button" data-uuid="{{ $detail->uuid }}" data-route="{{ route('admin.attribute_detail_update', [$detail->uuid, $detail->attribute_id]) }}" class="btn btn-success btn-xs tombol-edit-detail">Edit</button>
                                                                                    <button type="button" data-name="{{ $detail->detail_attribute }}" data-route="{{ route('admin.attribute_detail_hapus', $detail->uuid) }}" class="btn btn-danger btn-xs tombol-hapus">Hapus</button>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </table>
                                                                @endif
                                                        @endif
                                                    </td>
                                                    <td style="vertical-align: top" align="center">
                                                        <button type="button" class="btn btn-success btn-icon left-icon btn-xs tombol-edit" data-uuid="{{ $item->uuid }}" data-route="{{ route('admin.attribute_update', $item->uuid) }}"><i class="fa fa-edit"></i>Edit</button>

                                                        <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus" data-route="{{ route('admin.attribute_hapus', $item->uuid) }}" data-name="{{ $item->nama_attribute }}"><i class="fa fa-trash"></i>Hapus</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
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


@include('admin.attribute.tambah')
@include('admin.attribute.edit')
@include('admin.attribute-detail.edit')
@include('layouts.modal-hapus')
@endsection

@push('script')

	<!-- sortable -->
        <script src="{{ asset('assets/dist/js/sortable.min.js') }}"></script>

        <script>
            $(function () {
                updateNomorUrutSort();
            });

            document.addEventListener('DOMContentLoaded', function () {
                handle: '.drag-handle',

                new Sortable(document.getElementById('tableBody'), {
                    animation: 150,
                    handle: 'td',
                    onEnd: function () {
                        // Ambil urutan terbaru saat drop selesai
                        const rows = document.querySelectorAll('#tableBody tr');
                        const urutanBaru = [];

                        rows.forEach((row, index) => {
                            const nomorUrut = row.dataset.nomorUrut;
                            if (nomorUrut) {
                                urutanBaru.push({ id: nomorUrut, urutan: index + 1 });
                            }
                        });

                        // Kirim ke backend via fetch
                        fetch("{{ route('admin.attribute_urutkan') }}", {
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
                        })
                        .catch(err => {
                            console.error("Gagal menyimpan urutan:", err);
                        });

                        updateNomorUrutSort();
                    }
                });
            });

            function updateNomorUrutSort() {
                $('#tableBody tr').each(function (index) {
                    $(this).find('.no-urut-sort').text(index + 1);
                });
            }
        </script>
    <!-- sortable -->

    <script src="{{ asset('assets/axios.js') }}"></script>

    <script>
        $("#form-tambah").submit(function (e) {
            $("#btn-simpan").attr("disabled", true);
        });
        $("#form-edit").submit(function (e) {
            $("#btn-update").attr("disabled", true);
        });

        // EDIT
        $('.tombol-edit').click(function(){
            var route = $(this).data('route');
            var uuid  = $(this).data('uuid');
            axios.post('{{ route("admin.attribute_edit") }}', {id: uuid})
                .then(function (response) {
                    $.each(response.data, function(index, value){

                        let data = response.data;

                        $('#form-edit').attr('action', route);
                        $('#modal-edit').modal('show');         
                        $('#jenis_data_id').val(data.jenis_data_id);       
                        $('#nama_attribute').val(data.nama_attribute);       
                        $('#tipe_data').val(data.tipe_data).change();       
                        // $('#rowspan').val(data.rowspan);       
                        // $('#colspan').val(data.colspan);       
                    })
                });
        });

        // EDIT DETAIL
        $('.tombol-edit-detail').click(function(){
            var route = $(this).data('route');
            var uuid  = $(this).data('uuid');
            axios.post('{{ route("admin.attribute_detail_edit") }}', {id: uuid})
                .then(function (response) {
                    $.each(response.data, function(index, value){

                        let data = response.data;

                        $('#form-edit-detail').attr('action', route);
                        $('#modal-edit-detail').modal('show');         
                        $('#detail_attribute').val(data.detail_attribute);       
                        $('#tipe_data_detail').val(data.tipe_data).change();       
                    })
                });
        });
    </script>
@endpush