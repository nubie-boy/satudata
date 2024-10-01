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

	<!-- Morris Charts CSS -->
    {{-- <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/> --}}
@endpush
@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Cetak Data Statistik <br> {{ $jenis_data->jenis_data }}</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li><span>Jenis Data</span</li>
            <li><span>Statistik</span></li>
            <li class="active"><span>Cetak</span></li>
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
                        <a href="{{ route('admin.jenis_data') }}" class="btn btn-info btn-icon left-icon"> <i class="fa fa-arrow-circle-left"></i>
                            Kembali
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>

                {{-- <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table table-striped display">
                                    <tr>
                                        <th>Jenis Data</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->jenis_data }}</td>
                                    </tr>
                                    <tr>
                                        <th>SKPD</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->skpd->nama_skpd }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tahun</th>
                                        <td>:</td>
                                        <td>{{ $jenis_data->tahun }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

            <div class="panel panel-default border-panel card-view">

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="example" class="table table-bordered table-striped display">
                                    <thead class="bg-primary">
                                        <tr>
                                            @foreach ($jenis_data->data_attribute as $key => $attribute)
                                            <th {{ $attribute->rowspan > 0 ? "rowspan = ".$attribute->rowspan : '' }} {{ $attribute->colspan > 0 ? "colspan = ".$attribute->colspan : '' }}>
                                                {{ $attribute->nama_attribute }}
                                            </th>
                                            @endforeach
                                        </tr>

                                        @foreach ($jenis_data->data_attribute as $key => $attribute)
                                            @if ($attribute->colspan > 0)
                                                <tr>
                                                    @foreach ($attribute->attribute_detail as $item)
                                                       <th>{{ $item->detail_attribute }}</th>
                                                    @endforeach
                                                </tr>
                                            @endif
                                        @endforeach
                                    </thead>
                                    <tbody>
                                        @foreach ($result as $key => $item)
                                            <tr align="center">
                                                @foreach (explode(',', $item['input']) as $input)
                                                    <td>{{ $input }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                       <tr>
                                            @if ($sum != null)
                                                @foreach ($sum as $jumlah)
                                                        <th>{{ $jumlah }}</th>
                                                @endforeach
                                            @else
                                                <th></th>
                                            @endif
                                       </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>	

        </div>
        <!-- /Col -->
    </div>
    <!-- /Row -->
</div>


@include('layouts.modal-hapus')
@endsection