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

	<!-- Data table CSS -->
	<link href="{{ asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>
    <!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/>

	<!-- select2 CSS -->
	<link href="{{ asset('vendors/bower_components/select2/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>

    <link href="{{ asset('landing/css/animate.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/css/bootsnav.css')}}" rel="stylesheet" />
    <link href="{{ asset('landing/style.css')}}" rel="stylesheet">
    <link href="{{ asset('landing/css/responsive.css')}}" rel="stylesheet" />
    <!-- ========== End Stylesheet ========== -->

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    @toastr_css

    <style>
         .running-text {
            background: rgba(0, 0, 0, 0.6); /* hitam transparan biar elegan */
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            padding: 6px 0;
            text-align: center;
            position: relative;
            z-index: 9999;
        }

        .running-text marquee {
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .running-link {
            color: #FFD700; /* kuning emas agar kontras */
            font-weight: 600;
            text-decoration: underline;
        }

        .running-link:hover {
            color: #00FFFF; /* biru cyan saat hover */
            text-decoration: none;
        }
    </style>

    @stack('css')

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

            <div class="running-text">
                <marquee behavior="scroll" direction="left" scrollamount="5">
                    Dapatkan informasi terbaru mengenai Data Inflasi di Kota Banjarmasin melalui tautan berikut : 
                    <a href="https://kalsel.web.bps.go.id/siladeks" class="running-link" target="_blank">https://kalsel.web.bps.go.id/siladeks</a>
                </marquee>
            </div>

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
    @yield('konten')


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

    	<!-- Data table JavaScript -->
	<script src="{{ asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js')}}"></script>
	<script src="{{ asset('assets/dist/js/dataTables-data.js')}}"></script>
    
	<!-- Chartist JavaScript -->
    
	<script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/chartist/dist/chartist.min.js') }}"></script>
    
    <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js')}}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js')}}"></script>

    <!-- Select2 JavaScript -->
	<script src="{{ asset('vendors/bower_components/select2/dist/js/select2.full.min.js')}}"></script>

    <script src="{{ asset('landing/js/progress-bar.min.js')}}"></script>
    <script src="{{ asset('landing/js/isotope.pkgd.min.js')}}"></script>
    <script src="{{ asset('landing/js/imagesloaded.pkgd.min.js')}}"></script>
    <script src="{{ asset('landing/js/count-to.js')}}"></script>
    <script src="{{ asset('landing/js/YTPlayer.min.js')}}"></script>
    <script src="{{ asset('landing/js/bootsnav.js')}}"></script>
    <script src="{{ asset('landing/js/main.js')}}"></script>

    <script src="{{ asset('assets/axios.js') }}"></script>

    @toastr_js
	@toastr_render

    <script>
        $('.select2').select2();
    </script>

    @stack('script')

</body>
</html>