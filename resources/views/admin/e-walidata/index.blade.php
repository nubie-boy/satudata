@extends('layouts.admin')
@section('content')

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
                <div class="panel-heading">

                    @if ($bidangurusan->count() <= 0)
                        <form action="{{ route('admin.getBidangUrusanSipd') }}" method="POST" class="mb-10">
                            @csrf
                            @method('GET')
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa fa-retweet"></i>Tarik data bidang urusan
                            </button>
                        </form>
                    @endif

                    <div class="input-group mb-15"> <span class="input-group-addon bg-primary" style="color: white;">Bidang Urusan</span>
                        <select name="kodebidang" class="form-control select2">
                            <option value="all" selected>Semua Bidang Urusan</option>
                            @foreach ($bidangurusan as $bidang)
                                <option value="{{ $bidang->kodebidang }}">{{ $bidang->kodebidang.' - '.$bidang->uraibidang }}</option>
                            @endforeach
                        </select>
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-primary"><i class="fa fa-search"></i></button>
                            </span>
                    </div>
                    {{-- <div class="pull-left">
                        <button class="btn btn-primary btn-icon left-icon"><i class="fa fa-retweet"></i>
                            Tarik Data
                        </button>
                    </div> --}}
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
                                            <th>Kode SSD</th>
                                            <th>Uraian</th>
                                            <th>2022</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- @foreach ($data as $item)
                                            <tr>
                                                <td align="center">{{ $loop->iteration }}</td>
                                                <td align="left">{{ $item['kodeindikator'] }}</td>
                                                <td align="left">{{ $item['uraian_indikator'] }}</td>
                                                <td align="left">{{ $item['tahun'] }}</td>
                                            </tr>
                                        @endforeach --}}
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