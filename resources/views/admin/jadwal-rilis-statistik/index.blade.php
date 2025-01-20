@extends('layouts.admin')
@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Data Jadwal Rilis Statistik</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>Jadwal Rilis Statistik</span></li>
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
                        <a href="{{ route('admin.jadwalRilisStatistikTambah') }}" class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                            Tambah Data
                        </a>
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
                                            <th>Kegiatan Statistik Sektoral</th>
                                            <th>SKPD</th>
                                            <th>Frekuensi Penyelenggaraan</th>
                                            <th>No. Rekomendasi Statistik</th>
                                            <th>Tanggal Rilis/Diseminasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td align="center">{{ $loop->iteration }}</td>
                                                <td align="left">{{ $item->kegiatan_statistik_sektoral }}</td>
                                                <td align="left">{{ $item->nama_skpd }}</td>
                                                <td align="center">{{ $item->frekuensi_penyelenggaraan }}</td>
                                                <td align="center">{{ $item->no_rekomendasi_statistik }}</td>
                                                <td align="center">{{ \carbon\Carbon::parse($item->tanggal_rilis)->translatedFormat('d F Y') }}</td>
                                                <td align="center">
                                                    <a href="{{ route('admin.jadwalRilisStatistikEdit', $item->uuid) }}" type="button" class="btn btn-success btn-icon left-icon btn-xs"><i class="fa fa-edit"></i>Edit</a>

                                                    <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus" data-route="{{ route('admin.jadwalRilisStatistikHapus', $item->uuid) }}" data-name="{{ $item->kegiatan_statistik_sektoral }}"><i class="fa fa-trash"></i>Hapus</button>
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
                    })
                });
        });
    </script>
@endpush