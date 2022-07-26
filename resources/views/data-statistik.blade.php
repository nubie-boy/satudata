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
                        <img src="{{ asset('img/satu data biru.png')}}" class="logo" alt="Logo" style="height: 50px !important;">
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
                    <h1>{{ $jenis_data->skpd->nama_skpd }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">{{ $jenis_data->jenis_data." Tahun ".$jenis_data->tahun }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
    ============================================= -->
    <div class="blog-area single full-blog right-sidebar full-blog default-padding" style="background-image: url({{ asset('landing/img/shape/2.png')}}); background-size: cover;">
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
                                                <a href="#"><i class="fas fa-user"></i> {{ $jenis_data->skpd->nama_skpd }}</a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="fas fa-calendar-times"></i> {{ \carbon\carbon::parse($jenis_data->created_at)->translatedFormat('d F Y') }}</a>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <h3>
                                        Tabel Data
                                        <div style="float: right">
                                            <a href="{{ route('pdf', $jenis_data->uuid) }}" target="_blank" class="btn btn-outline-danger"><i class="fa fa-file-pdf"> PDF</i></a>
                                            <form id="form-excel" action="{{ route('excel') }}" style="display: inline !important" method="POST">
                                                @csrf
                                                <input type="hidden" name="uuid" value="{{ $jenis_data->uuid }}">
                                                <a href="#" onclick="document.getElementById('form-excel').submit();" class="btn btn-outline-success"><i class="fa fa-file-excel"> Excel</i></a>
                                            </form>
                                        </div>
                                    </h3>
                                    <hr>
                                    <p>
                                        <div class="table-responsive">
                                            <table id="example" class="table table-bordered table-striped display">
                                                <thead>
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
                                    </p>
                                    
    
                                    <h3>Grafik</h3>
                                    <hr><br>
                                    <p>
                                        <canvas id="chart_2" height="200"></canvas>
                                    </p>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Start Post Pagination -->
                        <div class="post-pagi-area" style="float: left !important;">
                            <a href="/">
                                <i class="fas fa-angle-double-left"></i> Dashboard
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
                                    <h4>Keterangan</h4>
                                </div>
                                <div class="sidebar-info">
                                    <table class="table" width="100%">
                                        <tr>
                                            <th>Nama SKPD</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->skpd->nama_skpd }}</td>
                                        </tr>
                                        <tr>
                                            <th>Data</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->jenis_data }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tahun</th>
                                            <td>:</td>
                                            <td>{{ $jenis_data->tahun }}</td>
                                        </tr>
                                        <tr>
                                            <th>Dibuat</th>
                                            <td>:</td>
                                            <td>{{ \carbon\carbon::parse($jenis_data->created_at)->translatedFormat('d F Y') }}</td>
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
    <footer class="bg-dark text-light">
        <div class="container">
            <div class="f-items default-padding">
                <div class="row">
                    <div class="col-lg-4 col-md-6 item">
                        <div class="f-item about">
                            <img src="{{ asset('landing/img/logo-light.png')}}" alt="Logo">
                            <p>
                                Excellence decisively nay man yet impression for contrasted remarkably. There spoke happy for you are out. Fertile how old address did showing.
                            </p>
                            <form action="#">
                                <input type="email" placeholder="Your Email" class="form-control" name="email">
                                <button type="submit"> <i class="arrow_right"></i></button>  
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 item">
                        <div class="f-item link">
                            <h4 class="widget-title">Quick LInk</h4>
                            <ul>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Home</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> About us</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Compnay History</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Features</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Blog Page</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Login</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 item">
                        <div class="f-item link">
                            <h4 class="widget-title">Community</h4>
                            <ul>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Career</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Leadership</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Strategy</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Services</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> History</a>
                                </li>
                                <li>
                                    <a href="#"><i class="fas fa-angle-right"></i> Components</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 item">
                        <div class="f-item contact-widget">
                            <h4 class="widget-title">Contact Info</h4>
                            <div class="address">
                                <ul>
                                    <li>
                                        <div class="icon">
                                            <i class="fas fa-home"></i>
                                        </div>
                                        <div class="content">
                                            <strong>Address:</strong>
                                            5919 Trussville Crossings Pkwy, Birmingham
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <div class="content">
                                            <strong>Email:</strong>
                                            <a href="mailto:info@validtheme.com">info@validtheme.com</a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <div class="content">
                                            <strong>Phone:</strong>
                                            <a href="tel:2151234567">+123 34598768</a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Start Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <p>&copy; Copyright 2021. All Rights Reserved by <a href="#">validthemes</a></p>
                    </div>
                    <div class="col-lg-6 text-right link">
                        <ul>
                            <li>
                                <a href="#">Terms</a>
                            </li>
                            <li>
                                <a href="#">Privacy</a>
                            </li>
                            <li>
                                <a href="#">Support</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Footer Bottom -->
    </footer>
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
        let grafik  = {!! json_encode($grafik) !!};
        let nama    = {!! json_encode($label) !!};

        let morrislabel = {!! json_encode($morrislabel) !!};
        let morris  = {!! json_encode($datamorris) !!};

        let color_random  = {!! json_encode($color_random) !!};
    </script>

    <script src="{{ asset('assets/dist/js/morris-data-ku.js')}}"></script>
	<script src="{{ asset('assets/dist/js/chartjs-grafik-ku.js')}}"></script>

</body>
</html>