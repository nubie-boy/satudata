@extends('layouts.admin')
@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Data Tema</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>Tema</span></li>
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
                        <button class="btn btn-primary btn-icon left-icon" data-toggle="modal" data-target="#modal-tambah"> <i class="fa fa-plus-square"></i>
                            Tambah Data
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-hover table-bordered table-striped display" >
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tema</th>
                                            <th>Icon</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td align="center">{{ $loop->iteration }}</td>
                                                <td align="left">{{ $item->bidang_urusan }}</td>
                                                <td align="center">
                                                    @if ($item->icon)
                                                        <a href="{{ asset('storage/tema/'. $item->icon) }}" target="_blank">
                                                            <img src="{{ asset('storage/tema/'. $item->icon) }}" width="85px" height="85px" alt="img">
                                                        </a>
                                                    @else
                                                        Tidak ada icon
                                                    @endif
                                                </td>
                                                <td align="center">
                                                    <button type="button" class="btn btn-success btn-icon left-icon tombol-edit" data-uuid="{{ $item->uuid }}" data-route="{{ route('admin.bidangUrusanUpdate', $item->uuid) }}"><i class="fa fa-edit"></i>Edit</button>

                                                    <button type="button" class="btn btn-danger btn-icon left-icon tombol-hapus" data-route="{{ route('admin.bidangUrusanHapus', $item->uuid) }}" data-name="{{ $item->bidang_urusan }}"><i class="fa fa-trash"></i>Hapus</button>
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

@include('admin.bidang-urusan.tambah')
@include('admin.bidang-urusan.edit')
@include('layouts.modal-hapus')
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
        // EDIT
        $('.tombol-edit').click(function(){
            var route = $(this).data('route');
            var uuid  = $(this).data('uuid');
            axios.post('{{ route("admin.bidangUrusanEdit") }}', {id: uuid})
                .then(function (response) {
                    $.each(response.data, function(index, value){

                        let data = response.data;

                        $('#form-edit').attr('action', route);
                                 
                        $('#modal-edit').modal('show');         
                        $('#bidang_urusan').val(data.bidang_urusan);       
                        $('#icon_lama').val(data.icon);       
                    })
                });
        });
    </script>
@endpush