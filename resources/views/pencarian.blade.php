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

        .disable-klik {
            pointer-events: none;
            -webkit-touch-callout: none;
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
    <div class="breadcrumb-area shadow dark bg-cover text-center text-light" style="background-image: url({{ asset('landing/img/shape/5.png') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Menampilkan hasil pencarian data statistik : <br> <u>{{ $keyword }}</u></h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">Pencarian data statistik</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
    ============================================= -->
    <div class="blog-area right-sidebar full-blog default-padding">
        <div class="container">
            <div class="blog-items">
                <div class="row">
                    <div class="blog-content col-lg-8 col-md-12">

                        @if ($jenis_data->count() > 0)
                            
                        <div class="blog-item-box">

                            <!-- Single Item -->
                            @foreach ($jenis_data as $item)
                                
                                <div class="single-item">
                                    <div class="item" style="margin-bottom: 5em">
                                        <div class="thumb">
                                            {{-- <a href="#"><img src="assets/img/1500x700.png" alt="Thumb"></a> --}}
                                            <div class="date">
                                                <strong>{{ date('d', strtotime($item->created_at)) }}</strong> 
                                                <span>
                                                    {{ \carbon\carbon::parse($item->created_at)->translatedFormat('F') }}
                                                    {{ \carbon\carbon::parse($item->created_at)->translatedFormat('Y') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="info">
                                            <div class="meta">
                                                <ul>
                                                    <li>
                                                        <a href="#"><i class="fas fa-user"></i>
                                                            {{ $item->skpd->nama_skpd }}</a>
                                                    </li>
                                                    {{-- <li>
                                                        <a href="#"><i class="fas fa-calendar-times"></i>
                                                            {{ \carbon\carbon::parse($item->created_at)->translatedFormat('d F Y') }}</a>
                                                    </li> --}}
                                                </ul>
                                            </div>
                                            <h3>
                                                <a href="{{ route('landing.data.statistik', $item->uuid) }}">{{ $item->jenis_data }}</a>
                                            </h3>
                                            <p>
                                                {{ $item->tujuan_kegiatan }}
                                            </p>
                                            <a class="btn circle btn-theme-border btn-xs" style="text-transform: capitalize !important;" href="{{ route('landing.data.statistik', $item->uuid) }}" target="_blank">Lihat detail...</a>
                                        </div>
                                    </div>
                                </div>

                            @endforeach
                            <!-- End Single Item -->

                            <div style="margin-top: -4em; display: flex; justify-content: space-between;">
                                <span>Total data : {{ $jenis_data->total() }}</span>
                                <span>Data per halaman : {{ $jenis_data->perPage() }}</span>
                            </div>
                            
                        </div>

                        @else
                            <center><h1>Data tidak ditemukan</h1></center>
                        @endif

                        
                        <!-- Pagination -->
                        {{-- <div class="row">
                            <div class="col-md-12 pagi-area text-center">
                                <nav aria-label="navigation">
                                    <ul class="pagination">
                                        <li class="page-item"><a class="page-link" href="#"><i class="fas fa-angle-double-left"></i></a></li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link" href="#"><i class="fas fa-angle-double-right"></i></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-12 pagi-area text-center">
                                <nav aria-label="navigation">
                                    <ul class="pagination">

                                        {{-- PREVIOUS PAGE --}}
                                        @if ($jenis_data->onFirstPage())
                                            <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-double-left"></i></a></li>
                                        @else
                                        <li class="page-item">
                                            <a class="page-link" title="Halaman sebelumnya" href="{{ $jenis_data->previousPageUrl() }}">
                                                <i class="fas fa-angle-double-left"></i>
                                            </a>
                                        </li>
                                        @endif
                                        

                                        {{-- PAGINATION LINKS --}}
                                        @foreach ($jenis_data->links()->elements as $element)
                                            @if (is_string($element))
                                                <span class="dots">{{ $element }}</span>
                                            @elseif (is_array($element))
                                                @foreach ($element as $page => $url)
                                                    @if ($page == $jenis_data->currentPage())
                                                        <li class="page-item active">
                                                            <a class="page-link" href="javascript:void(0)">{{ $page }}</a>
                                                        </li>
                                                    @else
                                                        <li class="page-item">
                                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach


                                        {{-- NEXT PAGE --}}
                                        @if ($jenis_data->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" title="Halaman selanjutnya" href="{{ $jenis_data->nextPageUrl() }}">
                                                    <i class="fas fa-angle-double-right"></i>
                                                </a>
                                            </li>
                                        @else
                                            <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-double-right"></i></a></li>
                                        @endif
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <div style="text-align: center; margin-top: 10px;">
                            Halaman {{ $jenis_data->currentPage() }} dari {{ $jenis_data->lastPage() }}
                        </div>
                

                    </div>

                    <!-- Start Sidebar -->
                    <div class="sidebar wow fadeInLeft col-lg-4 col-md-12">
                        <aside>
                            <div class="sidebar-item search">
                                <div class="sidebar-info">
                                    <form action="{{ route('landing.cari') }}" method="GET">
                                        {{-- @csrf --}}
                                        <input type="text" placeholder="Cari data statistik..." class="form-control" name="k" value="{{ request()->query('k') }}">
                                        <button type="submit"><i class="fas fa-search"></i></button>
                                    </form>
                                </div>
                            </div>
                            <div class="sidebar-item recent-post">
                                <div class="title">
                                    <h4>Data terbaru</h4>
                                </div>
                                <ul>

                                    @foreach ($jenis_data_terbaru as $item)
                                        <li>
                                            <div class="thumb">
                                                <a href="{{ route('landing.data.statistik', $item->uuid) }}" target="_blank">
                                                    <img src="{{ asset('img/stat-1.png') }}" alt="Thumb">
                                                </a>
                                            </div>
                                            <div class="info">
                                                <div class="meta-title">
                                                    <span class="post-date"><i class="fas fa-clock"></i> {{ \carbon\carbon::parse($item->created_at)->translatedFormat('d F Y') }}</span>
                                                </div>
                                                <a href="{{ route('landing.data.statistik', $item->uuid) }}" target="_blank">{{ $item->jenis_data }}</a>
                                            </div>
                                        </li>
                                    @endforeach

                                    {{-- <li>
                                        <div class="thumb">
                                            <a href="#">
                                                <img src="assets/img/800x800.png" alt="Thumb">
                                            </a>
                                        </div>
                                        <div class="info">
                                            <div class="meta-title">
                                                <span class="post-date"><i class="fas fa-clock"></i> 05 Jul, 2021</span>
                                            </div>
                                            <a href="#">Future Plan & Strategy for Consutruction </a>
                                        </div>
                                    </li> --}}
                                </ul>
                            </div>

                            <div class="sidebar-item category">
                                <div class="title">
                                    <h4>Kategori</h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>

                                        @foreach ($kategori as $item)
                                            <li>
                                                <a href="{{ route('landing.tema_data', $item['uuid']) }}" target="_blank">{{ $item['tema'] }} <span style="background-color: #4ac4f3; color: white;">{{ $item['jumlah'] }}</span></a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <div class="sidebar-item gallery">
                                <div class="title">
                                    <h4>
                                        <a href="{{ route('infografisIndex') }}" target="_blank">Infografis</a>
                                    </h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        @foreach ($infografis as $item)
                                            <a href="{{ route('infografisIndex') }}">
                                                <li>
                                                    <img src="{{ asset('storage/infografis/'. $item->foto) }}" alt="thumb" class="disable-klik">
                                                </li>
                                            </a>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            {{-- <div class="sidebar-item archives">
                                <div class="title">
                                    <h4>Archives</h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li><a href="#">Aug 2020</a></li>
                                        <li><a href="#">Sept 2020</a></li>
                                        <li><a href="#">Nov 2020</a></li>
                                        <li><a href="#">Dec 2020</a></li>
                                    </ul>
                                </div>
                            </div> --}}

                            {{-- <div class="sidebar-item social-sidebar">
                                <div class="title">
                                    <h4>follow us</h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li class="facebook">
                                            <a href="#">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                        </li>
                                        <li class="twitter">
                                            <a href="#">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        </li>
                                        <li class="pinterest">
                                            <a href="#">
                                                <i class="fab fa-pinterest"></i>
                                            </a>
                                        </li>
                                        <li class="linkedin">
                                            <a href="#">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div> --}}

                            {{-- <div class="sidebar-item tags">
                                <div class="title">
                                    <h4>tags</h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li><a href="#">Fashion</a>
                                        </li>
                                        <li><a href="#">Education</a>
                                        </li>
                                        <li><a href="#">nation</a>
                                        </li>
                                        <li><a href="#">study</a>
                                        </li>
                                        <li><a href="#">health</a>
                                        </li>
                                        <li><a href="#">food</a>
                                        </li>
                                        <li><a href="#">travel</a>
                                        </li>
                                    </ul>
                                </div>
                            </div> --}}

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

</body>
</html>