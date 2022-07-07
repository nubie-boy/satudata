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
    </style>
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
            <li><span>Jenis Data</span</li>
            <li class="active"><span>Statistik</span</li>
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
                        <a href="{{ route('admin.jenis_data') }}" class="btn btn-info btn-icon left-icon"> <i class="fa fa-arrow-circle-left"></i>
                            Kembali
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table table-striped display">
                                    <tr>
                                        <th>Jenis Data</th>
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
                        <a href="{{ route('admin.data_statistik_tambah', $jenis_data->uuid) }}" class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                            Tambah Data
                        </a>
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
                                            <th>No</th>
                                            @foreach ($jenis_data->data_attribute as $key => $attribute)
                                            <th {{ $attribute->rowspan > 0 ? "rowspan = ".$attribute->rowspan : '' }} {{ $attribute->colspan > 0 ? "colspan = ".$attribute->colspan : '' }}>
                                                {{ $attribute->nama_attribute }}
                                            </th>
                                            @endforeach
                                            <th>Aksi</th>
                                        </tr>

                                        @foreach ($jenis_data->data_attribute as $key => $attribute)
                                            @if ($attribute->colspan > 0)
                                                <tr>
                                                    <th></th>
                                                    @foreach ($attribute->attribute_detail as $item)
                                                       <th>{{ $item->detail_attribute }}</th>
                                                    @endforeach
                                                    <th></th>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </thead>
                                    <tbody>
                                        @foreach ($result as $key => $item)
                                            <tr align="center">
                                                <td>{{ $key + 1 }}</td>
                                                @foreach (explode(',', $item['input']) as $input)
                                                    <td>{{ $input }}</td>
                                                @endforeach
                                                <td>
                                                     <a href="{{ route('admin.data_statistik_edit', [$jenis_data->uuid, $item['kode_input']]) }}" class="btn btn-success btn-icon left-icon btn-xs tombol-edit"><i class="fa fa-edit"></i>Edit</a>

                                                    <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus" data-route="{{ route('admin.data_statistik_hapus', $item['kode_input']) }}" data-name="Data Statistik"><i class="fa fa-trash"></i>Hapus</button>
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
                                    </tfoot>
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


@include('layouts.modal-hapus')
@endsection

@push('script')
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
                        $('#nama_attribute').val(data.nama_attribute);       
                        $('#tipe_data').val(data.tipe_data).change();       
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