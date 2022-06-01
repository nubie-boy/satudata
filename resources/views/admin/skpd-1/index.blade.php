@extends('layouts.admin')
@section('content')

<div class="content">
    <div class="page-inner">
        <div class="page-header">
            <h4 class="page-title">Data SKPD</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="#">
                        <i class="flaticon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                {{-- <li class="nav-item">
                    <a href="#">DPRD</a>
                </li>
                <li class="separator">
                    <i class="flaticon-right-arrow"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Jumlah Anggota</a>
                </li> --}}
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Tabel Data</div>
                                <div class="card-tools">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#modal-tambah">
                                        <span class="btn-label">
                                            <i class="fa fa-plus-square"></i>
                                        </span>
                                        Tambah Data
                                    </button>
                                </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="basic-datatables" class="display table table-striped table-hover" >
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>SKPD</th>
                                        <th>Akun</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td align="center">{{ $loop->iteration }}</td>
                                            <td align="left">{{ $item->nama_skpd }}</td>
                                            <td>
                                                @if ($item->user_id)
                                                    {{ $item->user->username }}
                                                    <button type="button" class="btn btn-success btn-xs tombol-edit-akun" data-id="{{ $item->user_id }}" data-route="{{ route('admin.skpd_update_akun', $item->user_id) }}" title="Edit"><i class="fa fa-user-edit"></i></button>
                                                    <button type="button" class="btn btn-danger btn-xs tombol-hapus" data-route="{{ route('admin.skpd_hapus_akun', $item->user_id) }}" data-name="{{ $item->user->username }}" title="Hapus"><i class="fa fa-trash "></i></button>
                                                @else
                                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-tambah-akun{{ $item->id }}"><i class="fa fa-user-plus"> Buat Akun</i></button>
                                                    
                                                    @include('admin.skpd.tambah-akun')
                                                @endif    
                                            </td>
                                            <td align="center">
                                                <button type="button" class="btn btn-success btn-sm tombol-edit" data-uuid="{{ $item->uuid }}" data-route="{{ route('admin.skpd.update', $item->uuid) }}"><i class="fa fa-edit"> Edit</i></button>
                                                <button type="button" class="btn btn-danger btn-sm tombol-hapus" data-route="{{ route('admin.skpd.destroy', $item->uuid) }}" data-name="{{ $item->nama_skpd }}"><i class="fa fa-trash"> Hapus</i></button>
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

@include('admin.skpd.tambah')
@include('admin.skpd.edit')
@include('admin.skpd.edit-akun')
@include('layouts.modal-hapus')
@endsection
@push('script')
    <script>
		$(document).ready(function() {
			$('#basic-datatables').DataTable();
        });
    </script>

    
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
            axios.post('{{ route("admin.skpd_edit") }}', {id: uuid})
                .then(function (response) {
                    $.each(response.data, function(index, value){

                        let data = response.data;

                        $('#form-edit').attr('action', route);
                                 
                        $('#modal-edit').modal('show');         
                        $('#nama_skpd').val(data.nama_skpd);       
                    })
                });
        }); 


        // EDIT AKUN
        $('.tombol-edit-akun').click(function(){
            var route = $(this).data('route');
            var user_id = $(this).data('id');
            
            axios.post('{{ route("admin.skpd_edit_akun") }}', {id: user_id})
                .then(function (response) {
                    $.each(response.data, function(index, value){

                        let data = response.data;

                        $('#form-edit-akun').attr('action', route);
                                 
                        $('#modal-edit-akun').modal('show');         
                        $('#username').val(data.username);     
                        $('#user_id').val(data.id);     
                    })
                });
        }); 
    </script>
@endpush