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
            <h5 class="txt-dark">Data Rumah Sewa Milik Masyarakat</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>Rumah Sewa</span></li>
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
                        <h6 class="panel-title txt-dark">Tabel Data Rumah Sewa Milik Masyarakat</h6>
                    </div>
                    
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
                                            <th>Jenis Sarana</th>
                                            <th>Kecamatan</th>
                                            <th>Kelurahan</th>
                                            <th>Tipe/Luas Hunian</th>
                                            <th>Jumlah Hunian</th>
                                            <th>Tarif Sewa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($result as $item)
                                            <tr align="center">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item['jenis'] }}</td>
                                                <td>{{ $item['kecamatan'] }}</td>
                                                <td>{{ $item['kelurahan'] }}</td>
                                                <td>{{ $item['luas_hunian'] }}</td>
                                                <td>{{ $item['jumlah_hunian'] }}</td>
                                                <td>{{ number_format($item['tarif_sewa'],0,",",".") }}</td>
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