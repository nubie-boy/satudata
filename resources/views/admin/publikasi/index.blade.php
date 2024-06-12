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
                <h5 class="txt-dark">Publikasi</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li class="active"><span>Publikasi</span></li>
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
                            <a href="{{ route('admin.publikasiTambah') }}" class="btn btn-primary btn-icon left-icon"> <i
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
                                                <th>Judul</th>
                                                <th>Produsen Data</th>
                                                <th>Tanggal Rilis</th>
                                                <th>Ukuran File</th>
                                                <th>Deskripsi</th>
                                                <th>File</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $item)
                                                <tr align="center">
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td align="left">{{ $item->judul }}</td>
                                                    <td align="left">{{ $item->skpd ? $item->skpd->nama_skpd : "" }}</td>
                                                    <td>{{ \carbon\carbon::parse($item->tanggal_rilis)->translatedFormat('d F Y') }}</td>
                                                    <td>{{ $item->ukuran_file }}</td>
                                                    <td align="justify">{{ $item->deskripsi }}</td>
                                                    <td>
                                                        <a href="{{ asset('storage/publikasi/'. $item->file) }}" style="color: blue;" target="_blank">
                                                            {{-- <embed type="application/pdf" src="{{ asset('storage/publikasi/'. $item->file) }}" width="100" height="150"></embed> --}}
                                                            {{ $item->file }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.publikasiEdit', $item->uuid) }}"
                                                            class="btn btn-success btn-icon left-icon btn-xs tombol-edit"><i
                                                                class="fa fa-edit"></i>Edit
                                                        </a>

                                                        <button type="button"
                                                            class="btn btn-danger btn-icon left-icon btn-xs tombol-hapus"
                                                            data-route="{{ route('admin.publikasiHapus', $item->uuid) }}"
                                                            data-name="{{ $item->judul }}"><i
                                                                class="fa fa-trash"></i>Hapus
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
