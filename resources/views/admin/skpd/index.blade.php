@extends('layouts.admin')
@push('css')
    <style>
        table thead tr th {
            vertical-align: middle;
            text-align: center;
        }

        table tbody tr td {
            vertical-align: top !important;
        }
    </style>
@endpush
@section('content')

<div class="container">
				
				<!-- Title -->
				<div class="row heading-bg">
					<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
					  <h5 class="txt-dark">Data SKPD</h5>
					</div>
					<!-- Breadcrumb -->
					<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
					  <ol class="breadcrumb">
						<li><a href="#">Dashboard</a></li>
						<li class="active"><span>SKPD</span></li>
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
                                                        <th>SKPD</th>
                                                        <th>Akun Produsen Data</th>
                                                        <th>Akun Walidata Pendukung</th>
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
                                                                <table width="100%" class="table table-bordered">
                                                                    <tr class="bg-primary">
                                                                        <th style="text-align: center !important">Username</th>
                                                                        <th style="text-align: center !important">Aksi</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>{{ $item->user ? $item->user->username : '' }}</th>
                                                                        <td width="210cm" align="center">
                                                                            <button type="button" class="btn btn-success btn-icon left-icon btn-xs tombol-edit-akun mb-5" data-id="{{ $item->user_id }}" data-route="{{ route('admin.skpd_update_akun', $item->user_id) }}" title="Edit"><i class="fa fa-edit"></i>Edit</button>

                                                                            <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus mb-5" data-route="{{ route('admin.skpd_hapus_akun', $item->user_id) }}" data-name="{{ $item->user ? $item->user->username : '' }}" title="Hapus"><i class="fa fa-trash"></i> Hapus</button>

                                                                            <br>

                                                                            <a href="{{ route('admin.skpd_reset_password_akun', $item->user_id) }}" class="btn btn-dark btn-icon left-icon btn-xs btn-block" title="Reset Password"><i class="fa fa-refresh"></i> Reset Password</a>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                @else
                                                                    <button type="button" class="btn btn-primary btn-icon left-icon btn-sm" data-toggle="modal" data-target="#modal-tambah-akun{{ $item->id }}"><i class="fa fa-user-plus"></i>Buat Akun</button>
                                                                    
                                                                    @include('admin.skpd.tambah-akun')
                                                                @endif    
                                                            </td>
                                                            <td>
                                                                @if ($item->walidata_pendukung)
                                                                    <table width="100%" class="table table-bordered">
                                                                        <tr class="bg-primary">
                                                                            <th style="text-align: center !important">Username</th>
                                                                            <th style="text-align: center !important">Aksi</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>{{ $item->walidata_pendukung->user->username }}</th>
                                                                            <td width="210cm" align="center">
                                                                                <button type="button" class="btn btn-success btn-icon left-icon btn-xs mb-5 tombol-edit-akun-walidata" data-id="{{ $item->walidata_pendukung->user_id }}" data-route="{{ route('admin.walidataPendukungUpdate', $item->user_id) }}"><i class="fa fa-edit"></i>Edit</button>

                                                                                <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus mb-5" data-route="{{ route('admin.walidataPendukungHapus', $item->walidata_pendukung->user_id) }}" data-name="{{ $item->walidata_pendukung->user->username }}" title="Hapus"><i class="fa fa-trash"></i> Hapus</button>

                                                                                <a href="{{ route('admin.walidataPendukungReset', $item->walidata_pendukung->user_id) }}" class="btn btn-dark btn-icon left-icon btn-xs btn-block" title="Reset Password"><i class="fa fa-refresh"></i> Reset Password</a>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                @else
                                                                    <center>
                                                                        <button type="button" class="btn btn-primary btn-icon left-icon btn-sm" data-toggle="modal" data-target="#modal-tambah-walidata-pendukung{{ $item->id }}"><i class="fa fa-user-plus"></i>Buat Akun</button>
                                                                    </center>
                                                                    
                                                                    @include('admin.walidata-pendukung.tambah')
                                                                @endif    
                                                            </td>
                                                            <td align="center">
                                                                <button type="button" class="btn btn-success btn-icon left-icon tombol-edit btn-xs mb-5" data-uuid="{{ $item->uuid }}" data-route="{{ route('admin.skpd.update', $item->uuid) }}"><i class="fa fa-edit"></i>Edit</button>

                                                                <br>

                                                                <button type="button" class="btn btn-danger btn-icon left-icon tombol-hapus btn-xs" data-route="{{ route('admin.skpd.destroy', $item->uuid) }}" data-name="{{ $item->nama_skpd }}"><i class="fa fa-trash"></i>Hapus</button>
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

@include('admin.skpd.tambah')
@include('admin.skpd.edit')
@include('admin.skpd.edit-akun')
@include('admin.walidata-pendukung.edit')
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


        // EDIT AKUN SKPD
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

        // EDIT AKUN WALIDATA PENDUKUNG
        $('.tombol-edit-akun-walidata').click(function(){
            var route = $(this).data('route');
            var user_id = $(this).data('id');
            
            axios.post('{{ route("admin.walidataPendukungEdit") }}', {id: user_id})
                .then(function (response) {

                    let data = response.data;

                    $('#form-edit-akun-walidata-pendukung').attr('action', route);
                                
                    $('#modal-edit-akun-walidata-pendukung').modal('show');         
                    $('#username_walidata_pendukung').val(data.username);     
                    $('#user_id_walidata_pendukung').val(data.id);     
                });
        }); 
    </script>
@endpush