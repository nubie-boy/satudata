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

    <link href="{{ asset('landing/css/animate.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/bootsnav.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/style.css') }}" rel="stylesheet">
    <link href="{{ asset('landing/css/responsive.css') }}" rel="stylesheet" />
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
    {{-- <div class="breadcrumb-area shadow dark bg-cover text-center text-light" style="background-image: url({{ asset('landing/img/shape/5.png')}});">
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
    </div> --}}
    <!-- End Breadcrumb -->

    <!-- Start Blog
    ============================================= -->
    <div class="blog-area single full-blog right-sidebar full-blog p-5"
        style="background-image: url({{ asset('landing/img/shape/2.png') }}); background-size: cover;">
        <div class="container-fluid">
            <div class="col-12">
                <div class="table-responsive">

                    <div class='tableauPlaceholder' id='viz1664773946459'
                        style='width: 1100px !important; margin: auto !important;'>
                        <noscript><a href='#'><img alt='DATA PARIWISATA KOTA BANJARMASIN '
                                    src='https:&#47;&#47;public.tableau.com&#47;static&#47;images&#47;Vi&#47;VisualisasiDataInteraktifpadaDataPariwisataKotaBanjarmasin&#47;VisualisasiDataPariwisata&#47;1_rss.png'
                                    style='border: none' /></a>
                        </noscript>
                        <object class='tableauViz' style='display:none;'>
                            <param name='host_url' value='https%3A%2F%2Fpublic.tableau.com%2F' />
                            <param name='embed_code_version' value='3' />
                            <param name='site_root' value='' />
                            <param name='name'
                                value='VisualisasiDataInteraktifpadaDataPariwisataKotaBanjarmasin&#47;VisualisasiDataPariwisata' />
                            <param name='tabs' value='no' />
                            <param name='toolbar' value='yes' />
                            <param name='static_image'
                                value='https:&#47;&#47;public.tableau.com&#47;static&#47;images&#47;Vi&#47;VisualisasiDataInteraktifpadaDataPariwisataKotaBanjarmasin&#47;VisualisasiDataPariwisata&#47;1.png' />
                            <param name='animate_transition' value='yes' />
                            <param name='display_static_image' value='yes' />
                            <param name='display_spinner' value='yes' />
                            <param name='display_overlay' value='yes' />
                            <param name='display_count' value='yes' />
                            <param name='language' value='en-US' />
                        </object>
                    </div>
                    <script type='text/javascript'>
                        var divElement = document.getElementById('viz1664773946459');
                        var vizElement = divElement.getElementsByTagName('object')[0];
                        vizElement.style.width = '1100px';
                        vizElement.style.height = '2527px';
                        var scriptElement = document.createElement('script');
                        scriptElement.src = 'https://public.tableau.com/javascripts/api/viz_v1.js';
                        vizElement.parentNode.insertBefore(scriptElement, vizElement);
                    </script>

                </div>
            </div>
        </div>
    </div>
    <!-- End Blog -->

    <!-- Start Footer
    ============================================= -->
    @include('layouts/landing_footer')
    <!-- End Footer -->

    <!-- jQuery Frameworks
    ============================================= -->
    <script src="{{ asset('landing/js/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('landing/js/popper.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('landing/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('landing/js/modernizr.custom.13711.js') }}"></script>
    <script src="{{ asset('landing/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('landing/js/wow.min.js') }}"></script>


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
</body>

</html>
