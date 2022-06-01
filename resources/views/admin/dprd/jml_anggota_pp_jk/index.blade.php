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
            <h5 class="txt-dark">Jumlah Anggota DPRD Menurut Asal Partai Politik dan Jenis Kelamin di Kota Banjarmasin Tahun {{ $tahun }}</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>DPRD</span</li>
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
                        <a href="{{ route('admin.dprd.jml_anggota_pp_jk_tambah') }}" class="btn btn-primary btn-icon left-icon"> <i class="fa fa-plus-square"></i>
                            Tambah Data
                        </a>
                    </div>
                    <div class="pull-right">
                        <form class="form-inline my-2 my-lg-0" method="POST">
                            @csrf
                            @method('GET')
                            <select name="tahun" class="form-control" required>
                                @for ($i = date('Y'); $i > 2000; $i--)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                            <button type="submit" class="btn btn-primary btn-anim"><i class="fa fa-eye" style="color: white;"></i><span class="btn-text">Tampilkan</span></button>
                        </form>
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
                                            <th rowspan="2">No</th>
                                            <th rowspan="2">Partai Politik</th>
                                            <th colspan="3">Jenis Kelamin</th>
                                            <th rowspan="2">Tahun</th>
                                            <th rowspan="2">Aksi</th>
                                        </tr>
                                        <tr>
                                            <th>Laki-laki</th>
                                            <th>Perempuan</th>
                                            <th>Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td align="center">{{ $loop->iteration }}</td>
                                                <td>{{ $item->partai_politik }}</td>
                                                <td align="center">{{ $item->jk_laki_laki }}</td>
                                                <td align="center">{{ $item->jk_perempuan }}</td>
                                                <td align="center">{{ $item->jumlah }}</td>
                                                <td align="center">{{ $item->tahun }}</td>
                                                <td align="center">
                                                    <a href="{{ route('admin.dprd.jml_anggota_pp_jk_edit', $item->id) }}" class="btn btn-success btn-icon left-icon tombol-edit"><i class="fa fa-edit"></i>Edit</a>

                                                    <button type="button" class="btn btn-danger btn-icon left-icon tombol-hapus" data-route="{{ route('admin.dprd.jml_anggota_pp_jk_hapus', $item->id) }}" data-name="{{ $item->partai_politik }}"><i class="fa fa-trash"></i>Hapus</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2">Total</th>
                                            <th>{{ $total_laki_laki }}</th>
                                            <th>{{ $total_perempuan }}</th>
                                            <th>{{ $total }}</th>
                                            <th colspan="2"></th>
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