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
                <h5 class="txt-dark">Jenis Data <u>{{ Auth::user()->skpd->nama_skpd }}</u></h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li class="active"><span>Jenis Data</span< /li>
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
                            <a href="{{ route('user.jenis_data_tambah') }}" class="btn btn-primary btn-icon left-icon"> <i
                                    class="fa fa-plus-square"></i>
                                Tambah Data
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
                                                <th>Judul Data</th>
                                                <th>Penyelenggara</th>
                                                <th>Tahun</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $item)
                                                <tr>
                                                    <td align="center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->jenis_data }}</td>
                                                    <td align="center">{{ $item->skpd->nama_skpd }}</td>
                                                    <td align="center">{{ $item->tahun }}</td>
                                                    <td align="center">
                                                        @if ($item->data_attribute)
                                                            <a href="{{ route('user.data_statistik', $item->uuid) }}"
                                                                class="btn btn-info btn-icon left-icon btn-xs"><i
                                                                    class="fa fa-bar-chart"></i>Data Statistik</a>

                                                            {{-- <a href="{{ route('user.data_statistik_cetak', $item->uuid) }}" class="btn btn-primary btn-icon left-icon btn-xs"><i class="fa fa-print"></i>Cetak Data Statistik</a> --}}
                                                        @endif

                                                        <a href="{{ route('user.attribute', $item->uuid) }}"
                                                            class="btn btn-dark btn-icon left-icon btn-xs"><i
                                                                class="fa fa-list"></i>Attribute</a>

                                                        <a href="{{ route('user.jenis_data_edit', $item->uuid) }}"
                                                            class="btn btn-success btn-icon left-icon btn-xs tombol-edit"><i
                                                                class="fa fa-edit"></i>Edit</a>

                                                        <button type="button"
                                                            class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus"
                                                            data-route="{{ route('user.jenis_data_hapus', $item->uuid) }}"
                                                            data-name="{{ $item->jenis_data }}"><i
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

    @include('layouts.modal-hapus')
@endsection
