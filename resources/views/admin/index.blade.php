@extends('layouts.admin')
@push('css')
    <!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css') }}" rel="stylesheet" type="text/css" />

    <!-- Chartist CSS -->
    <link href="{{ asset('vendors/bower_components/chartist/dist/chartist.min.css') }}" rel="stylesheet" type="text/css" />
@endpush
@section('content')
    <div class="container pt-30">
        <!-- Row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="row">

                    <div class="col-sm-6 col-xs-12">
                        <div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <span class="txt-light block counter"><span
                                                            class="counter-anim">{{ $skpd }}</span></span>
                                                    <span class="capitalize-font block">Data SKPD</span>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i class="fa fa-users data-right-rep-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xs-12">
                        <div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <span class="txt-light block counter"><span
                                                            class="counter-anim">{{ $count_data_statistik }}</span></span>
                                                    <span class="capitalize-font block">Semua Data Statistik</span>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i class="fa fa-bar-chart  data-right-rep-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-sm-12 col-xs-12">
                        <div class="panel panel-primary border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-light">Data Statistik</h6>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table id="datable_1" class="table table-hover display">
                                            <thead>
                                                <tr>
                                                    <th>Judul Data</th>
                                                    <th>SKPD</th>
                                                    <th>Tahun</th>
                                                    <th>Publish</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($jenis_data as $item)
                                                    <tr>
                                                        <td>{{ $item->jenis_data }}</td>
                                                        <td>{{ $item->skpd->nama_skpd }}</td>
                                                        <td>{{ $item->tahun }}</td>
                                                        <td align="center">
                                                            @if ($item->status_publish == 0)
                                                                <span class="badge badge-danger"><i class="fa fa-times"></i></span>
                                                            @else
                                                                <span class="badge badge-success"><i class="fa fa-check"></i></span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($item->data_attribute)
                                                                <a href="{{ route('admin.data_statistik', $item->uuid) }}"
                                                                    class="btn btn-info btn-icon left-icon btn-xs"><i
                                                                        class="fa fa-eye"></i>Lihat Data</a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="{{ route('admin.jenis_data') }}" class="btn btn-dark btn-block" style="margin-top: 20px;">Lihat data statistik selengkapnya...</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="panel panel-primary border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-light">Statistik Pengunjung</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            {{-- <a href="{{ route('admin.insertVerif') }}" class="btn btn-info">Insert Verifikasi</a> --}}
                            <a href="{{ route('admin.copyDefOp') }}" style="display: none" class="btn btn-info">Copy Nama Attribute ke Def Op</a>
                            <a href="{{ route('admin.resetAllPassword') }}" style="display: none" class="btn btn-info">Reset Semua Password user</a>
                            
                            <!-- Histats.com  (div with counter) -->
                            {{-- <div id="histats_counter"></div> --}}
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <!-- /Row -->

    </div>
@endsection
@push('script')

<script>
    $('#datable_1').DataTable({
        ordering: false
    });
</script>

    <script src="{{ asset('assets/dist/js/dashboard-data.js') }}"></script>

    <!-- Histats.com  START  (aync)-->
    <script type="text/javascript">
        var _Hasync = _Hasync || [];
        _Hasync.push(['Histats.start', '1,4728104,4,424,112,75,00011111']);
        _Hasync.push(['Histats.fasi', '1']);
        _Hasync.push(['Histats.track_hits', '']);
        (function() {
            var hs = document.createElement('script');
            hs.type = 'text/javascript';
            hs.async = true;
            hs.src = ('//s10.histats.com/js15_as.js');
            (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(hs);
        })();
    </script>
    <noscript><a href="/" target="_blank"><img src="//sstatic1.histats.com/0.gif?4728104&101" alt=""
                border="0"></a></noscript>
    <!-- Histats.com  END  -->
@endpush
