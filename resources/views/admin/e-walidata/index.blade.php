@extends('layouts.admin')
@section('content')
<style>
    table thead tr th {
        text-align: center !important;
    }
</style>

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">E-Walidata</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>E-Walidata</span></li>
            </ol>
        </div>
        <!-- /Breadcrumb -->
    </div>
    <!-- /Title -->
				
    <!-- Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                
                <div style="margin-bottom: 15px;">
                    @if ($bidangurusan->count() <= 0)
                        <form action="{{ route('admin.getBidangUrusanSipd') }}" method="POST" style="display: inline">
                            @csrf
                            @method('GET')
                            <button type="submit" class="btn btn-info btn-sm">
                                <i class="fa fa-retweet"></i>Tarik data bidang urusan
                            </button>
                        </form>
                    @endif

                    {{-- @if ($ewalidata->count() <= 0)
                        <form action="{{ route('admin.GetEwalidata') }}" method="POST" style="display: inline">
                            @csrf
                            @method('GET')
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fa fa-retweet"></i>Tarik E-Walidata
                            </button>
                        </form>                        
                    @endif --}}

                    <div class="btn-group">
                        <div class="dropdown">
                            <button aria-expanded="false" data-toggle="dropdown" class="btn btn-primary btn-sm dropdown-toggle" type="button"><i class="fa fa-retweet"></i> Tarik E-walidata <span class="caret"></span></button>
                            <ul role="menu" class="dropdown-menu">
                                @for ($i = date('Y'); $i >= 2020; $i--)
                                    <li><a href="{{ route('admin.GetEwalidata', $i) }}">{{ $i }}</a></li>
                                @endfor
                            </ul>
                        </div>
                    </div>
                </div>

                    {{-- @if ($cek == 0)
                        <form action="{{ route('admin.UpdateEwalidata') }}" method="POST" style="display: inline">
                            @csrf
                            @method('GET')
                            <button type="submit" class="btn btn-dark btn-sm">
                                <i class="fa fa-retweet"></i>Tarik E-Walidata Tahun 2020 dan 2021
                            </button>
                        </form> 
                    @endif --}}

                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Data Statistik Sektoral SIPD E-Walidata</h6>
                    </div>
                    
                    <div class="clearfix"></div>
                </div>

                <form action="{{ route('admin.EwalidataFilter') }}" method="GET">
                    @csrf

                    <div class="input-group mb-30 mt-10"> 
                        <span class="input-group-addon bg-primary" style="color: white;">Bidang Urusan</span>

                        <select name="kodebidang" class="form-control select2">
                            <option value="all" selected>Semua Bidang Urusan</option>
                            @foreach ($bidangurusan as $bidang)
                                <option value="{{ $bidang->kodebidang }}" {{ $uraibidang == $bidang->uraibidang ? "selected" : "" }}>{{ $bidang->kodebidang.' - '.$bidang->uraibidang }}</option>
                            @endforeach
                        </select>

                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i><span class="btn-text"> Filter</span></button>
                        </span>
                    </div>
                </form>

                @if($uraibidang != '')
                    <div class="mt-2 mb-5" style="text-align: center; font-weight: bold; font-size: 20px; color: black;">
                        Menampilkan  Data Statistik Sektoral SIPD E-Walidata Berdasarkan Bidang <br> <u>{{ $uraibidang }}</u>
                    </div>
                    <hr>
                @endif


                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-hover table-bordered table-striped display" >
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode SSD</th>
                                            <th>Uraian</th>
                                            <th>Satuan</th>
                                            {{-- <th>Kode Bidang</th>
                                            <th>Uraian Bidang</th> --}}
                                            <th>2020</th>
                                            <th>2021</th>
                                            <th>2022</th>
                                            <th>2023</th>
                                            <th>2024</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ewalidata as $item)
                                            <tr align="center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td align="left">{{ $item->kodeindikator }}</td>
                                                <td align="left">{{ $item->uraian_indikator }}</td>
                                                <td>{{ $item->satuan }}</td>
                                                {{-- <td>{{ $item->kodebidang }}</td>
                                                <td align="left">{{ $item->uraibidang }}</td> --}}
                                                <td>{{ $item->data_2020 }}</td>
                                                <td>{{ $item->data_2021 }}</td>
                                                <td>{{ $item->data_2022 }}</td>
                                                <td>{{ $item->data_2023 }}</td>
                                                <td>{{ $item->data_2024 }}</td>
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