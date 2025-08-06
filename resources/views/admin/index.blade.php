@extends('layouts.admin')
@push('css')
    <!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css') }}" rel="stylesheet" type="text/css" />

    <!-- Chartist CSS -->
    <link href="{{ asset('vendors/bower_components/chartist/dist/chartist.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        .morris-hover.morris-default-style .morris-hover-row-label {
            color: black !important;
        }
    </style>
@endpush
@section('content')
    <div class="container pt-30">
        <!-- Row -->
        <div class="row">
            <div class="col-lg-12">

                <div class="row mb-5">
                    <div class="col-lg-6">
						<div class="panel panel-default border-panel card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jumlah Data Statistik (Publish)</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div id="data_statistik_publish" class="morris-chart"></div>
							</div>
						</div>
					</div>

                    <div class="col-lg-6">
						<div class="panel panel-default border-panel card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jumlah Publikasi dan Infografis</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div id="grafik_publikasi_infografis" class="morris-chart"></div>
							</div>
						</div>
					</div>

                    <div class="col-lg-12">
						<div class="panel panel-default border-panel card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jumlah Data Statistik Menurut Tema</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div id="data_menurut_tema" class="morris-chart"></div>
							</div>
						</div>
					</div>

                    {{-- <div class="col-lg-12">
						<div class="panel panel-default border-panel card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jumlah Data Statistik Menurut Unit Kerja</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div id="grafik_data_menurut_unit_kerja" class="morris-chart"></div>
							</div>
						</div>
					</div> --}}

                    <div class="col-lg-12">
						 <div class="panel panel-default border-panel card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jumlah Data Statistik Menurut Unit Kerja</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
                                    <div style="height: 500px; overflow-y: auto;">
									<canvas id="grafik_data_menurut_unit_kerja_2"></canvas>
                                    </div>
								</div>	
							</div>
						</div>
					</div>

                    <div class="col-lg-12">
						<div class="panel panel-default border-panel card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jumlah Download Data</h6>
								</div>
                                <div class="pull-right">
                                    <div style="min-width: 200px; width: 120px;">
                                        <select id="select-tahun" class="form-control" id="">
                                            @for ($i = date('Y'); $i >= 2019 ; $i--)
                                                <option value="{{ $i }}" {{ $i == date('Y') ? "selected" : "" }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    
                                </div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div id="grafik_download_data" class="morris-chart"></div>
							</div>
						</div>
					</div>

                </div>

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
                                    <h6 class="panel-title txt-light">Data Statistik Terbaru</h6>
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

    <!-- ChartJS JavaScript -->
	<script src="{{ asset('assets/vendors/chart.js/Chart.min.js') }}"></script>

    <!-- Morris Charts JavaScript -->
    @php
        // $warnaDasar = ['#0092ee', '#ff6b6b', '#00c292', '#ab8ce4', '#fec107', '#f75b36', '#9e9e9e', '#00bcd4', '#607d8b', '#8bc34a'];
        // $jumlahTahun = count($tahunList);
        // $barColors = array_slice(array_pad($warnaDasar, $jumlahTahun, '#cccccc'), 0, $jumlahTahun);
    @endphp

    <script>
        document.getElementById('select-tahun').addEventListener('change', () => {
            const tahun = document.getElementById('select-tahun').value;
            loadGrafik(tahun);
        });


        let chart; // simpan chart global

        function renderChart(data) {
            // Hapus chart sebelumnya
            $('#grafik_download_data').empty();

            chart = Morris.Bar({
                element: 'grafik_download_data',
                data: data,
                xkey: 'bulan',
                ykeys: ['total'],
                labels: ['Total'],
                barColors: ['#0092ee'],
                barRatio: 0.4,
                xLabelAngle: 25,
                pointSize: 1,
                barOpacity: 1,
                pointStrokeColors:['#0092ee'],
                behaveLikeLine: true,
                grid: false,
                gridTextColor:'#878787',
                hideHover: 'auto',
                resize: true,
                gridTextFamily:"Roboto"
            });
        }

        function loadGrafik(tahun) {
            let urlTemplate = "{{ route('admin.grafikDownloadData', ['tahun' => '__TAHUN__']) }}";
            let url = urlTemplate.replace('__TAHUN__', tahun);

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    renderChart(data);
                })
                .catch(err => {
                    console.error('Error:', err);
                });
        }
    </script>


    <script>
        const grafik_1 = @json($grafik_jumlah_data_statistik);
        const grafik_2 = @json($grafik_data_menurut_tema);
        const grafik_3 = @json($grafik_data_menurut_unit_kerja);

        // GRAFIK 3
        const label = grafik_3.map(item => item.unit_kerja);
        const totals = grafik_3.map(item => item.total);
        const ctx2 = document.getElementById("grafik_data_menurut_unit_kerja_2").getContext("2d");

        const data2 = {
            labels: label,
            datasets: [{
                label: "Total",
                backgroundColor: "#0092ee",
                borderColor: "rgba(0,146,238,1)",
                borderWidth: 1,
                data: totals
            }]
        };
        let jumlahData = data2.labels.length;
        let tinggiPerBar = 15; // misal 50px per bar

        let canvas = document.getElementById("grafik_data_menurut_unit_kerja_2");
        canvas.height = jumlahData * tinggiPerBar;


        const grafik_4 = @json($grafik_publikasi_infografis);
        const grafik_5 = @json($grafik_log_download);

        @verbatim
        /*
            const ykeys = [
                @foreach ($tahunList as $i => $tahun)
                    '{{ chr(97 + $i) }}'@if (!$loop->last),@endif
                @endforeach
            ];
            const labels = [
                @foreach ($tahunList as $tahun)
                    '{{ $tahun }}'@if (!$loop->last),@endif
                @endforeach
            ];
            const barColors = @json($barColors);
        */
        @endverbatim
    </script>

    <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js') }}"></script>
    <script src="{{ asset('grafik-data.js') }}"></script>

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
        <noscript>
            <a href="/" target="_blank"><img src="//sstatic1.histats.com/0.gif?4728104&101" alt="" border="0"></a>
        </noscript>
    <!-- Histats.com  END  -->
@endpush
