<!DOCTYPE html>
<html lang="en">

<head>
    {{-- <x-captcha-js /> --}}

    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Softar - Software Landing Page">

    <!-- ========== Page Title ========== -->
    <title>Satu Data | Kota Banjarmasin</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="{{ asset('img/logo-pemko.png') }}" type="image/x-icon">

    <!-- ========== Start Stylesheet ========== -->
    <link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/font-awesome.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/themify-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/elegant-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/flaticon-set.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/magnific-popup.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/owl.theme.default.min.css') }}" rel="stylesheet" />

    <!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css') }}" rel="stylesheet" type="text/css" />

    <!-- Data table CSS -->
	<link href="{{ asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>
    <!-- Fontawesome v6 -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="{{ asset('landing/css/animate.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/bootsnav.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/style.css') }}" rel="stylesheet">
    <link href="{{ asset('landing/css/responsive.css') }}" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet" />
    <!-- ========== End Stylesheet ========== -->

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    @toastr_css

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="landing/js/html5/html5shiv.min.js"></script>
      <script src="landing/js/html5/respond.min.js"></script>
    <![endif]-->

    <style>
        table thead tr th {
            text-align: center;
            vertical-align: middle !important;
        }

        table tfoot tr th {
            text-align: center;
            vertical-align: middle !important;
        }
    </style>

</head>

<body>

    <!-- Preloader Start -->
    <div class="se-pre-con"></div>
    <!-- Preloader Ends -->

    <!-- Header
    ============================================= -->
    <header id="home">

        <!-- Start Navigation -->
        <nav class="navbar navbar-default navbar-sticky bootsnav on no-full">

            <div class="container">

                <!-- Start Atribute Navigation -->
                <div class="attr-nav">
                    <ul>
                        <li class="button"><a href="{{ route('login') }}">Login</a></li>
                    </ul>
                </div>
                <!-- End Atribute Navigation -->

                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="/">
                        <img src="{{ asset('img/satu-data.png') }}" class="logo" alt="Logo">
                    </a>
                </div>
                <!-- End Header Navigation -->

                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav navbar-right" data-in="#" data-out="#">
                        <li>
                            <a href="/" class="smooth-menu">Beranda</a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>
        <!-- End Navigation -->

    </header>
    <!-- End Header -->

    <!-- Start Breadcrumb
    ============================================= -->
    <div class="breadcrumb-area shadow dark bg-cover text-center text-light"
        style="background-image: url({{ asset('landing/img/shape/5.png') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>{{ $jenis_data->skpd->nama_skpd }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">{{ $jenis_data->jenis_data . ' Tahun ' . $jenis_data->tahun }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
    ============================================= -->
    <div class="blog-area single full-blog right-sidebar full-blog default-padding"
        style="background-image: url({{ asset('landing/img/shape/2.png') }}); background-size: cover;">
        <div class="container">
            <div class="blog-items">
                <div class="row">
                    <div class="blog-content wow fadeInUp col-lg-8 col-md-12">
                        <div class="item">

                            <div class="blog-item-box">
                                <div class="info">
                                    <div class="meta">
                                        <ul>
                                            <li>
                                                <a href="#"><i class="fas fa-user"></i>
                                                    {{ $jenis_data->skpd->nama_skpd }}</a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="fas fa-calendar-times"></i>
                                                    {{ \carbon\carbon::parse($jenis_data->created_at)->translatedFormat('d F Y') }}</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-8">
                                            <span style="font-size: 20px; font-weight: bold;">{{ $jenis_data->jenis_data. ' Tahun ' . $jenis_data->tahun }}</span>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div style="float: right;">
                                                <a href="" class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#download-pdf" data-tooltip="tooltip" data-placement="top" title="Unduh PDF">
                                                    <i class="fa fa-file-pdf"></i>
                                                </a>

                                                <a href="" class="btn btn-outline-success btn-xs" data-toggle="modal" data-target="#download-excell" data-tooltip="tooltip" data-placement="top" title="Unduh Excel">
                                                    <i class="fa fa-file-excel"></i>
                                                </a>

                                                <a href="" class="btn btn-outline-dark btn-xs" data-toggle="modal" data-target="#download-json" data-tooltip="tooltip" data-placement="top" title="Unduh JSON">
                                                    <i class="fa fa-file-code"></i>
                                                </a>

                                                <a href="" class="btn btn-outline-success btn-xs" data-toggle="modal" data-target="#download-csv" data-tooltip="tooltip" data-placement="top" title="Unduh CSV">
                                                    <i class="fa fa-file-csv"></i>
                                                </a>

                                                {{-- <form id="form-excel" action="{{ route('excel') }}"
                                                    style="display: inline !important" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="uuid" value="{{ $jenis_data->uuid }}">
                                                    <a href="#" onclick="document.getElementById('form-excel').submit();" class="btn btn-outline-success"><i class="fa fa-file-excel"> Excel</i></a>
                                                </form> --}}
                                            </div>
                                        </div>

                                        @include('modal-download-file')
                                        @include('modal-download-excel')
                                        @include('modal-download-csv')
                                        @include('modal-download-json')

                                    </div>
                                    <hr>
                                    <p>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped display">
                                            <thead style="background-color: #4ac4f3; color: white;">
                                                <tr>
                                                    <th
                                                        {{ $jenis_data->globalRowSpan > 0 ? 'rowspan=' . $jenis_data->globalRowSpan . '' : '' }}>
                                                        No</th>
                                                    @foreach ($jenis_data->data_attribute as $item)
                                                        <th
                                                            @if ($item->set_colspan && $item->set_colspan > 0) colspan="{{ $item->set_colspan }}" @elseif ($jenis_data->globalRowSpan > 0) rowspan="2" @endif>
                                                            {{ $item->nama_attribute }}</th>
                                                    @endforeach
                                                </tr>

                                                @if ($jenis_data->globalRowSpan > 0)
                                                    <tr>
                                                        @foreach ($jenis_data->data_attribute as $key => $attribute)
                                                            {{-- @if ($attribute->colspan > 0) --}}
                                                            @foreach ($attribute->attribute_detail as $item)
                                                                <th>{{ $item->detail_attribute }}</th>
                                                            @endforeach
                                                            {{-- @endif --}}
                                                        @endforeach
                                                    </tr>
                                                @endif
                                            </thead>
                                            <tbody>
                                                @foreach ($result as $key => $item)
                                                    <tr align="center">
                                                        <td>{{ $key + 1 }}</td>
                                                        @foreach ($item['raw_inputs'] as $index => $dataInput)
                                                            <td>
                                                                @if ($dataInput['tipe_data'] == 'number')
                                                                    {{ $dataInput['value'] !== null && $dataInput['value'] !== ' ' ? format_rupiah($dataInput['value']) : '' }}
                                                                @else
                                                                    {{ $dataInput['value'] }}
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th></th>
                                                    @foreach ($sum as $index => $value)
                                                        @if (isset($tipeDataKolom[$index]) && $tipeDataKolom[$index] === 'number')
                                                            <th>{{ format_rupiah($value) }}</th>
                                                        @else
                                                            <th>-</th>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    </p>

                                    
                                    <div style="color: black; word-wrap: break-word; white-space: normal;">
                                        <span style="font-weight: bold;">Catatan :</span> <br>
                                        <span style="text-align: justify;">{{ $jenis_data->catatan }}</span>
                                    </div>

                                    <br><br>

                                    <div class="mb-1">
                                        <span style="font-size: 20px; font-weight: bold;">
                                            Definisi Operasional
                                        </span>
                                    </div>
                                    <hr><br>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped display">
                                            <thead style="background-color: #4ac4f3; color: white;">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Variabel</th>
                                                    <th>Definisi Operasional</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($definisi_operasional as $item)
                                                    <tr>
                                                        <td align="center">{{ $loop->iteration }}</td>
                                                        <td>{{ $item->variabel }}</td>
                                                        <td>{{ $item->definisi_operasional }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>


                                    {{-- <h3>Grafik</h3>
                                    <hr><br>
                                    <p>
                                        <canvas id="chart_2" height="200"></canvas>
                                    </p> --}}

                                </div>
                            </div>
                        </div>

                        <!-- Start Post Pagination -->
                        <div class="post-pagi-area" style="float: left !important;">
                            <a href="/">
                                <i class="fas fa-angle-double-left"></i> Beranda
                            </a>
                            {{-- <a href="#">
                                Next Post <i class="fas fa-angle-double-right"></i>
                                <h5>The earth brown</h5>
                            </a> --}}
                        </div>
                        <!-- End Post Pagination -->

                    </div>
                    <!-- Start Sidebar -->
                    <div class="sidebar wow fadeInLeft col-lg-4 col-md-12">
                        <aside>
                            <div class="sidebar-item category">
                                <div class="title">
                                    <h4>Ringkasan Metadata</h4>
                                </div>
                                <div class="sidebar-info">
                                    <table class="table" width="100%">
                                        {{-- <tr>
                                            <th>No. Rekomendasi Statistik</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->no_rekomendasi_statistik }}</td>
                                        </tr> --}}
                                        <tr>
                                            <th>Judul Data</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->jenis_data }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tema</th>
                                            <td>:</td>
                                            <td>
                                                {{ !empty($jenis_data->bidang_urusan) ? $jenis_data->bidang_urusan->bidang_urusan : '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Tahun</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->tahun }}</td>
                                        </tr>
                                        <tr>
                                            <th>Penyelenggara</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->skpd->nama_skpd }}</td>
                                        </tr>
                                        <tr>
                                            <th>Alamat Penyelenggara</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->alamat_penyelenggara }}</td>
                                        </tr>
                                        <tr>
                                            <th>Penanggung Jawab</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->penanggung_jawab }}</td>
                                        </tr>
                                        <tr>
                                            <th>Jabatan Penanggung Jawab</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->jabatan_penanggung_jawab }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tujuan Kegiatan</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->tujuan_kegiatan }}</td>
                                        </tr>
                                        <tr>
                                            <th>Klasifikasi Akses Data</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->klasifikasi_akses_data }}</td>
                                        </tr>
                                        <tr>
                                            <th>Frekuensi Pemutakhiran Data</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->frekuensi_pemutakhiran_data }}</td>
                                        </tr>
                                        <tr>
                                            <th>Variabel Utama</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->variabel_utama }}</td>
                                        </tr>
                                        <tr>
                                            <th>Cakupan Wilayah</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->cakupan_wilayah }}</td>
                                        </tr>
                                        <tr>
                                            <th>Cara Pengumpulan Data</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->cara_pengumpulan_data }}</td>
                                        </tr>
                                        <tr>
                                            <th>Petugas Pengumpulan Data</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->petugas_pengumpulan_data }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>



                            <div class="sidebar-item category">
                                <div class="title">
                                    <h4>Keterangan</h4>
                                </div>
                                <div class="sidebar-info">
                                    <table class="table" width="100%">
                                        <tr>
                                            <th>Dibuat</th>
                                            <td>:</td>
                                            <td>{{ \carbon\carbon::parse($jenis_data->created_at)->translatedFormat('d F Y') }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                        </aside>
                    </div>
                    <!-- End Start Sidebar -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog -->

    <!-- Start Footer
    ============================================= -->
    @include('layouts.landing_footer')
    <!-- End Footer -->

    <!-- jQuery Frameworks
    ============================================= -->
    <script src="{{ asset('landing/js/jquery-1.12.4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('landing/js/popper.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('landing/js/modernizr.custom.13711.js') }}"></script>
    <script src="{{ asset('landing/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('landing/js/wow.min.js') }}"></script>


	<!-- Data table JavaScript -->
	<script src="{{ asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js') }}"></script>

    <!-- Chartist JavaScript -->

    <script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/chartist/dist/chartist.min.js') }}"></script>

    <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js') }}"></script>

    <script src="{{ asset('landing/js/progress-bar.min.js') }}"></script>
    <script src="{{ asset('landing/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/js/count-to.js') }}"></script>
    <script src="{{ asset('landing/js/YTPlayer.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootsnav.js') }}"></script>
    <script src="{{ asset('landing/js/main.js') }}"></script>
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> --}}

    @toastr_js
	@toastr_render

    <script>
    
        $(document).ready(function() {
            $('[data-tooltip="tooltip"]').tooltip();
        });

        $(".tabel-data").DataTable();

        // $("#form-download-pdf").submit(function(e) {
        //     $("#icon-submit").attr("class", 'fa fa-spinner fa-spin');
        //     $("#btn-submit").attr("disabled", true);
        //     return true;
        // });

        $("#btn-submit").click(function () {
            // toastr.success('File berhasil di download');
            $('#download-pdf').modal('hide');
        });

        $("#btn-submit-excell").click(function () {
            // toastr.success('File berhasil di download');
            $('#download-excell').modal('hide');
        });

        $("#btn-submit-json").click(function () {
            // toastr.success('File berhasil di download');
            $('#download-json').modal('hide');
        });

        $("#btn-submit-csv").click(function () {
            // toastr.success('File berhasil di download');
            $('#download-csv').modal('hide');
        });

        // window.onTurnstileSuccess = function (code) {
        //     document.querySelector('form button[type="submit"]').disabled = false;
        // }
    </script>

    @if ($grafik)
        <script>
            let grafik = {!! json_encode($grafik) !!};
            let nama = {!! json_encode($label) !!};

            let morrislabel = {!! json_encode($morrislabel) !!};
            let morris = {!! json_encode($datamorris) !!};

            let color_random = {!! json_encode($color_random) !!};
        </script>

        <script src="{{ asset('assets/dist/js/morris-data-ku.js') }}"></script>
        <script src="{{ asset('assets/dist/js/chartjs-grafik-ku.js') }}"></script>
    @endif

</body>

</html>
