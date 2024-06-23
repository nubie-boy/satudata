@extends('layouts.admin')
@push('css')
    <style>
        table thead tr th {
            text-align: center;
            color: white !important;
        }
    </style>
@endpush
@section('content')
    <div class="container">

        <!-- Title -->
        <div class="row heading-bg">
            <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
                <h5 class="txt-dark">Data Kesehatan</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li class="active"><span>Data Kesehatan</span></li>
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
                            <button data-toggle="modal" data-target="#tambah" class="btn btn-primary btn-icon left-icon"> <i
                                    class="fa fa-plus-square"></i>
                                Tambah Data
                            </button>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="datable_1" class="table table-hover table-bordered table-striped display">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th>No</th>
                                                <th>Judul</th>
                                                <th>Data</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $item)
                                                <tr align="center">
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td align="left">{{ $item->judul }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.dataKesehatanDetail', $item->uuid) }}" class="btn btn-dark btn-icon left-icon btn-xs btn">
                                                            <i class="fa fa-info-circle"></i>Detail
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <button type="button"
                                                            class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus"
                                                            data-route="{{ route('admin.dataKesehatanHapus', $item->uuid) }}"
                                                            data-name="{{ $item->judul }}"><i
                                                                class="fa fa-trash"></i>Hapus</button>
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

    @include('admin.data-kesehatan.tambah')
    @include('layouts.modal-hapus')
@endsection
@push('script')
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <script>toastr.error('{{ $error }}');</script>
        @endforeach
    @endif

    <script>
        $("#form-tambah").submit(function(e) {
            $("#btn-submit").attr("disabled", true);
            $("#icon-submit").attr("class", 'fa fa-spinner fa-spin');
            return true;
        });
    </script>
    
@endpush
