<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Softar - Software Landing Page">

    <!-- ========== Page Title ========== -->
    <title>Satu Data | Kota Banjarmasin</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="{{ asset('img/logo-pemko.png')}}" type="image/x-icon">

    <!-- ========== Start Stylesheet ========== -->
    <link href="{{ asset('landing/css/bootstrap.min.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/font-awesome.min.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/themify-icons.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/elegant-icons.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/flaticon-set.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/magnific-popup.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/owl.carousel.min.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/owl.theme.default.min.css')}}" rel="stylesheet" />

    <!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/>

    <!-- select2 CSS -->
	<link href="{{ asset('vendors/bower_components/select2/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>

    <!-- Data table CSS -->
	<link href="{{ asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>

    <link href="{{ asset('landing/css/animate.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/bootsnav.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/style.css')}}" rel="stylesheet">
    <link href="{{ asset('landing/css/responsive.css')}}" rel="stylesheet" />
    <!-- ========== End Stylesheet ========== -->

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="landing/js/html5/html5shiv.min.js"></script>
      <script src="landing/js/html5/respond.min.js"></script>
    <![endif]-->

    <style>
        /* table thead tr th {
            text-align: center;
            vertical-align: middle !important;
        }

        table tbody tr td {
            vertical-align: middle !important;
        } */

        .line-br {
            content: "";
            margin: -10px 0;
            display: block;
        }

        .select2-container .select2-selection--single {
            height: 37.5px !important;
            /* height: calc(1.5em + 0.75rem + 2px) !important; */
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 37px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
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
                        <img src="{{ asset('img/satu-data.png')}}" class="logo" alt="Logo">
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
    <div class="breadcrumb-area shadow dark bg-cover text-center text-light" style="background-image: url({{ asset('landing/img/shape/5.png')}});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Publikasi</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">Publikasi</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
    ============================================= -->
    <div class="blog-area single full-blog right-sidebar full-blog default-padding" style="background-image: url({{ asset('landing/img/shape/2.png')}}); background-size: cover;">
        <div class="container" style="margin-top: -80px !important;">
            <div class="blog-items">
                <div class="row">
                    <div class="blog-content wow fadeInUp col-lg-12 col-md-12">
                        <div class="item">

                            <div class="blog-item-box">
                                <div class="info">
                                    {{-- <div class="meta">
                                        <ul>
                                            <li>
                                                <a href="#"><i class="fas fa-user"></i> {{ $skpd->nama_skpd }}</a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="fas fa-calendar-times"></i> {{ \carbon\carbon::parse($jenis_data->created_at)->translatedFormat('d F Y') }}</a>
                                            </li>
                                        </ul>
                                    </div> --}}
                                    
                                    <div style="justify-content: space-between; display: flex;">
                                        <h3>Data Publikasi</h3>

                                        <form class="form-inline mb-2">
                                            <input class="form-control mr-sm-2" style="min-height: 35px" type="text" placeholder="Cari...">
                                            <button class="btn mb-2 my-sm-0" type="submit" style="background-color: #4ac4f3">
                                                <i class="fa fa-search text-white"></i>
                                            </button>
                                          </form>
                                    </div>

                                    <hr>
                                    @foreach ($data as $item)
                                        <div class="row mb-2">
                                            <div class="col-md-2 mt-3">
                                                {{-- <img src="{{ asset('storage/publikasi/'. $item->file) }}" width="700px" height="280px"> --}}
                                                <iframe style="border:1px solid black;" scrolling="auto" type="image/png" src="{{ asset('storage/publikasi/'. $item->file) }}" width="149px" height="200px"></iframe>
                                                <br>
                                                <form method="POST" action="{{ route('publikasiDownload') }}" style="margin-top: -10px !important;">
                                                    @csrf
                                                    <input type="text" name="file" value="{{ $item->file }}" hidden>
                                                    <button type="submit" class="btn btn-block mt-2" style="background-color: #4ac4f3; color: white;">Unduh Publikasi</button>
                                                </form>
                                                {{-- <a href="{{ asset('storage/publikasi/'. $item->file) }}" download="publikasi" class="btn btn-block mt-2" style="background-color: #4ac4f3; color: white;">Unduh Publikasi</a> --}}
                                            </div>

                                            <div class="col-md-10 mt-2">
                                                <h4 style="text-decoration: underline;">{{ $item->judul }}</h4>

                                                <small style="font-size: 11px;">
                                                    Tanggal Rilis : {{ \carbon\carbon::parse($item->tanggal_rilis)->translatedFormat('d M Y') }}

                                                    <span class="line-br">Ukuran File : {{ $item->ukuran_file }}</span>
                                                </small> 
                                                <br>

                                                <p>
                                                    {{ $item->deskripsi }}
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                    @endforeach
                                    
                                    {{-- <div class="table-responsive">
                                        <table class="table table-bordered" width="100%">

                                            @foreach ($data as $item)
                                                <tr style="vertical-align: top;">
                                                    <td>
                                                        <img src="{{ asset('storage/publikasi/'. $item->file) }}" width="700px" height="280px">
                                                        <br>
                                                        <button class="btn btn-primary btn-block mt-2">Unduh Publikasi</button>
                                                    </td>
                                                    <td align="justify">
                                                        <h4 style="text-decoration: underline;">{{ $item->judul }}</h4>

                                                        <small>
                                                            Tanggal Rilis : {{ \carbon\carbon::parse($item->tanggal_rilis)->translatedFormat('d M Y') }}

                                                            <span class="line-br">Ukuran File : {{ $item->ukuran_file }}</span>
                                                        </small> 
                                                        <br>

                                                        <p>{{ $item->deskripsi }}</p>
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </table>
                                    </div> --}}
                                                                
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
    <script src="{{ asset('landing/js/jquery-1.12.4.min.js')}}"></script>
    <script src="{{ asset('landing/js/popper.min.js')}}"></script>
    <script src="{{ asset('landing/js/bootstrap.min.js')}}"></script>
    <script src="{{ asset('landing/js/jquery.appear.js')}}"></script>
    <script src="{{ asset('landing/js/jquery.easing.min.js')}}"></script>
    <script src="{{ asset('landing/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{ asset('landing/js/modernizr.custom.13711.js')}}"></script>
    <script src="{{ asset('landing/js/owl.carousel.min.js')}}"></script>
    <script src="{{ asset('landing/js/wow.min.js')}}"></script>

	<!-- Select2 JavaScript -->
	<script src="{{ asset('vendors/bower_components/select2/dist/js/select2.full.min.js')}}"></script>

	<!-- Data table JavaScript -->
	<script src="{{ asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js') }}"></script>
    
    <!-- Data table JavaScript -->
	<script src="{{ asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js')}}"></script>
	<script src="{{ asset('assets/dist/js/dataTables-data.js')}}"></script>
    
	<!-- Chartist JavaScript -->
    
	<script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/chartist/dist/chartist.min.js') }}"></script>
    
    <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js')}}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js')}}"></script>

    <script src="{{ asset('landing/js/progress-bar.min.js')}}"></script>
    <script src="{{ asset('landing/js/isotope.pkgd.min.js')}}"></script>
    <script src="{{ asset('landing/js/imagesloaded.pkgd.min.js')}}"></script>
    <script src="{{ asset('landing/js/count-to.js')}}"></script>
    <script src="{{ asset('landing/js/YTPlayer.min.js')}}"></script>
    <script src="{{ asset('landing/js/bootsnav.js')}}"></script>
    <script src="{{ asset('landing/js/main.js')}}"></script>

    <script>
        $(function () {
            $('.select2').select2({
                allowClear: true,
            });
        });
    </script>

</body>
</html>