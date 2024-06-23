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
                    <li><span>Data Kesehatan</span></li>
                    <li class="active"><span>Detail</span></li>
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
                            <h6 class="panel-title txt-dark">{{ $data->judul }}</h6>
                        </div>
                        <div style="text-align: right;">
                            <a href="{{ route('admin.dataKesehatanIndex') }}" class="btn btn-default btn-icon left-icon"> <i
                                class="fa fa-arrow-circle-left"></i>
                            Kembali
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
                                                {{-- <th>No</th> --}}
                                                @foreach ($keys as $item)
                                                    <th>{{ $item }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data->data as $key => $item)
                                                <tr align="center">
                                                    {{-- <td align="center">{{ $key+1 }}</td> --}}
                                                    @foreach ($item as $k => $val)
                                                        <td>{{ $val }}</td>
                                                    @endforeach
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

@endsection
