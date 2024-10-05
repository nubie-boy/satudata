@extends('layouts.admin')
@push('css')
    <style>
        table tr th {
            text-align: center;
        }
    </style>
@endpush
@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Notifikasi</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>Notifikasi</span></li>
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
                    <div class="justify-content-between">
                        <h6>
                            <span style="padding-right: 2%">
                                Semua Notifikasi 
                                <sup class="label label-danger">{{ $data->count() }}</sup>
                            </span>
                            <span style="padding-right: 2%">|</span>
                            <span>
                                Belum dibaca 
                                @if ($data->where('status_baca', 0)->count() > 0)
                                    <sup class="label label-danger">{{ $data->where('status_baca', 0)->count() }}</sup>
                                @endif
                            </span>
                        </h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table display" >
                                    @foreach ($data as $item)
                                        <tr @if ($item->status_baca == 0) style="background-color: #abf2a2;" @endif>
                                            <td width="2%" align="center">
                                                @if ($item->status_baca == 0)
                                                    <i class="fa fa-dot-circle-o" style="font-size: 20px;"></i>
                                                @endif
                                            </td>
                                            <td>
                                                <h6>{{ $item->dari }}</h6>
                                                {{ $item->keterangan }}
                                            </td>
                                            <td>
                                                <span style="font-weight: bold;">{{ $item->nama_skpd }}</span> <br>
                                                {{ $item->judul_data }}
                                            </td>
                                            <td style="font-weight: bold;" align="center">
                                                <small>
                                                    {{ \carbon\carbon::parse($item->created_at)->format('d-m-Y') }} |
                                                    {{ \carbon\carbon::parse($item->created_at)->format('H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.data_statistik', $item->uuid_jenis_data) }}" class="btn btn-dark btn-lg" data-toggle="tooltip" title="Lihat data" style="padding: 2px 8px !important;">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                <button type="button" class="btn btn-danger btn-lg tombol-hapus" data-route="{{ route('hapusNotif', $item->id) }}" data-name="Notifikasi" style="padding: 2px 8px !important;" data-toggle="tooltip" title="Hapus"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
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