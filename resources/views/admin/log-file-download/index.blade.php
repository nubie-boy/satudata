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
                <h5 class="txt-dark">Log File Download</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li class="active"><span>Log File Download</span></li>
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
                            <a href="{{ route('admin.LogFileDownloadIndex.excel') }}" class="btn btn-success btn-icon left-icon"> <i
                                    class="fa fa-file-excel"></i>
                                Unduh Data
                            </a>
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
                                                <th>Email</th>
                                                <th>Jenis Data</th>
                                                <th>Jenis File</th>
                                                <th>Tanggal Download</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $item)
                                                <tr align="center">
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td align="left">{{ $item->email }}</td>
                                                    <td align="left">{{ $item->jenis_data }}</td>
                                                    <td>{{ $item->jenis_file }}</td>
                                                    <td>{{ \carbon\carbon::parse($item->created_at)->translatedFormat('d F Y') }}</td>
                                                    <td>
                                                        @if ($item->jenis_data_uuid)
                                                            {{-- <a href="{{ route('admin.LogFileDownloadIndex.dowloadExcel', $item->jenis_data_uuid) }}" class="btn btn-success btn-icon left-icon btn-xs">
                                                                <i class="fa fa-file-excel"></i>Unduh
                                                            </a> --}}
                                                            <a href="{{ route('admin.data_statistik', $item->jenis_data_uuid) }}" class="btn btn-dark btn-icon left-icon btn-xs">
                                                                <i class="fa fa-bar-chart"></i>Data Statistik
                                                            </a>
                                                        @endif

                                                        <button type="button" class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus" data-route="{{ route('admin.LogFileDownloadHapus', $item->uuid) }}" data-name="{{ $item->jenis_data }}">
                                                            <i class="fa fa-trash"></i>Hapus
                                                        </button>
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
