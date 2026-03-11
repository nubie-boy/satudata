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
    <link href="{{ asset('landing/css/animate.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/css/bootsnav.css') }}" rel="stylesheet" />
    <link href="{{ asset('landing/style.css') }}" rel="stylesheet">
    <link href="{{ asset('landing/css/responsive.css') }}" rel="stylesheet" />
    <!-- ========== End Stylesheet ========== -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    {{-- <script defer src="https://umami.banjarmasinkota.go.id/script.js" data-website-id="207b65a9-c0fb-4638-81df-e2fe561ce495"></script> --}}

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="landing/js/html5/html5shiv.min.js"></script>
      <script src="landing/js/html5/respond.min.js"></script>
    <![endif]-->

    <style>
        .hover-cap {
            /* font-size: 12px;
            text-transform: uppercase;
            font-weight: 400;
            background: #fff none repeat scroll 0 0;
            bottom: 0;
            color: black;
            height: 65px;
            padding-top: 25px;
            left: 0;
            overflow: hidden;
            perspective: 1px;
            position: absolute;
            text-align: center;
            text-transform: uppercase;
            -webkit-transform: translateY(75px);
            -moz-transform: translateY(75px);
            -ms-transform: translateY(75px);
            -o-transform: translateY(75px);
            transform: translateY(75px);
            -webkit-transition: all 0.4s ease 0s;
            -moz-transition: all 0.4s ease 0s;
            transition: all 0.4s ease 0s;
            width: 100%; */
            
            display: none;
            border: 1px solid #000;
            height: 30px;
            width: 290px;
            margin-left: 10px;

        }

        a:hover+.hover-cap {
            display: block;
        }

        .disable-klik {
            pointer-events: none;
            -webkit-touch-callout: none;
        }

        textarea::placeholder {
            color: #ffffff !important;
            opacity: 0.5 !important;
            font-style: italic;
        }

        input::placeholder {
            font-style: italic;
        }

        .tabel-span {
            width: 91%;
        }

        @media screen and (max-width: 768px) {
            .tabel-span {
                width: 100%;  /* Table width for smaller screens */
                /* table-layout: auto; */
            }
        }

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

    @toastr_css

</head>

<body>

    <!-- Preloader Start -->
    <div class="se-pre-con"></div>
    <!-- Preloader Ends -->

    <!-- Header
    ============================================= -->
    <header id="beranda">

        <!-- Start Navigation -->
        <nav class="navbar navbar-default attr-bg navbar-fixed white no-background bootsnav">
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
                        <img src="{{ asset('img/satu-data.png') }}" class="logo logo-display" alt="Logo">
                        <img src="{{ asset('img/satu-data.png') }}" class="logo logo-scrolled" alt="Logo">
                        {{-- <img src="{{ asset('landing/img/logo-light.png')}}" class="logo logo-display" alt="Logo">
                        <img src="{{ asset('landing/img/logo.png')}}" class="logo logo-scrolled" alt="Logo"> --}}
                    </a>
                </div>
                <!-- End Header Navigation -->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav navbar-right" data-in="#" data-out="#">
                        <li class="d-block d-sm-none"><a href="{{ route('login') }}" style="font-size: 11px !important;">Login</a></li>
                        <li>
                            <a href="#beranda" class="smooth-menu" style="font-size: 11px !important;">Beranda</a>
                        </li>
                        <li class="dropdown dropdown-right">
                            <a href="#" class="dropdown-toggle smooth-menu" data-toggle="dropdown" style="font-size: 11px !important;">Statistik</a>
                            <ul class="dropdown-menu">
                                {{-- <li>
                                    <a class="smooth-menu" href="#tentang">Tentang</a>
                                </li> --}}
                                <li>
                                    <a class="smooth-menu" href="#data_skpd">Data Unit Kerja</a>
                                </li>
                                <li><a class="smooth-menu" href="#tema-data">Tema Data</a></li>
                                <li><a href="https://banjarmasinkota.bps.go.id/" target="_blank">Data Statistik Dasar</a></li>
                                {{-- <li><a class="smooth-menu" href="#geospasial">Data Geospasial</a></li> --}}
                                <li><a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank">Data Geospasial</a></li>
                                <li><a href="{{ route('landing.renduk.index') }}">Data Renduk</a></li>
                            </ul>
                        </li>
                        {{-- <li>
                            <a href="https://kadiskominfo.banjarmasinkota.go.id" target="_blank">Teras Data Berbagi</a>
                        </li> --}}
                        

                        <li class="dropdown dropdown-right">
                            <a href="#" class="dropdown-toggle smooth-menu" data-toggle="dropdown" style="font-size: 11px !important;">Integrasi</a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('EwalidataIndex') }}">E-Walidata</a></li>
                                <li><a href="{{ route('apiRumahSewaIndex') }}">Data Rumah Sewa</a></li>
                                {{-- <li><a href="{{ route('dataKesehatanIndex') }}">Data Kesehatan</a></li> --}}
                                <li><a href="https://tdb.banjarmasinkota.go.id/" target="_blank">Teras Data Berbagi</a></li>
                            </ul>
                        </li>

                        <li>
                            <a class="smooth-menu" href="#publikasi" style="font-size: 11px !important;">Publikasi</a>
                        </li>

                        <li>
                            <a class="smooth-menu" href="#infografis" style="font-size: 11px !important;">Infografis</a>
                        </li>

                        <li>
                            <a href="{{ route('landing.jadwalRilisStatistik.index') }}" style="font-size: 11px !important;">Jadwal Rilis Statistik</a>
                        </li>

                        {{-- <li>
                            <a class="smooth-menu" href="#contact" style="font-size: 11px !important;">Kontak</a>
                        </li> --}}

                        {{-- <li class="dropdown active dropdown-right">
                            <a href="#" class="dropdown-toggle smooth-menu" data-toggle="dropdown">Visualisasi</a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('demografi') }}">Demografi</a></li>
                                <li><a href="{{ route('pariwisata') }}">Pariwisata</a></li>
                                <li><a href="{{ route('pendidikan') }}">Pendidikan</a></li>
                            </ul>
                        </li> --}}
                    </ul>
                </div>
                <!-- /.navbar-collapse -->
            </div>
        </nav>
        <!-- End Navigation -->

    </header>
    <!-- End Header -->

    <!-- Start Banner
    ============================================= -->
    <div class="banner-area text-capitalized bg-bottom text-light text-default"
        style="background-image: url({{ asset('landing/img/shape/11.png') }});">
        <div class="container">
            <div class="double-items">
                <div class="row align-center">

                    <div class="col-lg-6 info">
                        <h2 class="wow fadeInRight" data-wow-defaul="300ms">Satu Data<strong>Kota
                                Banjarmasin</strong></h2>
                        <p class="wow fadeInLeft" data-wow-delay="500ms">
                            Dinas Komunikasi, Informasi dan Statistik Kota Banjarmasin
                        </p>

                        <a class="btn btn-md btn-light effect wow fadeInUp smooth-menu" style="padding: 10px 10px !important;" data-wow-delay="700ms" href="{{ route('landing.tabel_data_statistik') }}" target="_blank">
                            Statistik Sektoral
                            <i class="fas fa-angle-right"></i>
                        </a>

                        <a class="btn btn-md btn-light effect wow" style="padding: 10px 10px !important;" href="https://banjarmasinkota.bps.go.id/" target="_blank">
                            Statistik Dasar
                            <i class="fas fa-angle-right"></i>
                        </a>

                        <a class="btn btn-md btn-light effect wow fadeInUp smooth-menu" style="padding: 10px 10px !important;" href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank">
                            Geospasial
                            <i class="fas fa-angle-right"></i>
                        </a>


                        <form action="{{ route('landing.cari') }}" method="GET" target="_blank">
                            {{-- @csrf --}}
                            <input type="text" placeholder="Cari data statistik" class="form-control" name="k" value="{{ request()->query('k') }}">
                            <button type="submit" style="background: linear-gradient(90deg, rgba(74, 196, 243, 1) 48%, rgba(1, 135, 186, 1) 100%)"><i class="fa fa-search"></i></button>  
                        </form>
                    </div>


                    <div class="col-lg-5 offset-lg-1 thumb wow fadeInRight" data-wow-delay="900ms">
                        <img src="{{ asset('landing/img/illustration/11.png') }}" alt="Thumb">
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- End Banner -->

    <!-- TENTANG
    ============================================= -->
    {{-- <div id="tentang" class="about-area default-padding">
       
        <div class="fixed-shape-left">
            <img src="{{ asset('landing/img/shape/9.png') }}" alt="Shape">
        </div>
        
        <div class="container">
            <div class="about-items">
                <div class="row align-center">
                    <div class="col-lg-6">
                        <div class="thumb">
                            <img class="wow fadeInLeft" data-wow-delay="300ms"
                                src="{{ asset('landing/img/illustration/7.png') }}" alt="Thumb">
                        </div>
                    </div>
                    <div class="col-lg-6 info wow fadeInRight">
                        <h4>Tentang</h4>
                        <h2>Satu Data Kota Banjarmasin</h2>
                        <ul>
                            <li>
                                <h5 style="text-align: justify;">
                                    Mewujudkan ketersediaan data yang akurat, mutakhir, terpadu, dapat
                                    dipertanggungjawabkan, mudah diakses dan dibagipakaikan antara instansi pusat dan
                                    daerah sebagai dasar perencanaan, pelaksanaan, evaluasi dan pengendalian pembangunan
                                </h5>
                            </li>
                            <li>
                                <h5 style="text-align: justify;">
                                    Mendorong keterbukaan dan transparansi data, serta mendukung terciptanya perencanaan
                                    dan perumusan kebijakan yang berbasis pada data
                                </h5>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- TENTANG -->


     <!-- Start TEMA DATA
    ============================================= -->
    <div id="tema-data" class="our-features-area text-center relative">
        <!-- Fixed BG -->
        <div class="fixed-bg" style="background-image: url({{ asset('landing/img/shape/17.png') }});"></div>
        <!-- Fixed BG -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h2 class="area-title">Tema Data</h2>
                        <div class="devider"></div>
                        {{-- <p>
                            Outlived no dwelling denoting in peculiar as he believed. Behaviour excellent middleton be as it curiosity departure ourselves very extreme future. 
                        </p> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="feature-items">
                <div class="row">
                    @foreach ($tema as $item)
                        <!-- Single Item -->
                        <div class="single-item col-lg-4 col-md-2">
                            <a href="{{ route('landing.tema_data', $item->uuid) }}" target="_blank">
                                <div class="item">
                                    <div class="icon">
                                        {{-- <i class="flaticon-home"></i> --}}
                                        @if ($item->icon)
                                            <img src="{{ asset('storage/tema/'. $item->icon) }}" width="150" height="150" alt="icon">
                                        @else
                                            <img src="{{ asset('img/capitol.png') }}" width="150" height="150">
                                        @endif
                                    </div>
                                    {{-- <div class="info">
                                        <h4>{{ $item->bidang_urusan }}</h4>
                                        <p>
                                            Passage weather as up am exposed. And natural related man subject eagerness.
                                        </p>
                                    </div> --}}
                                </div>
                            </a>

                        </div>
                        <!-- End Single Item -->
                    @endforeach
                </div>

                {{-- <a href="{{ route('landing.tabel_data_statistik') }}" class="btn btn-md btn-dark effect wow fadeInUp smooth-menu" data-wow-delay="200ms">
                    Lihat semua data...
                </a> --}}
                <br>
            </div>
        </div>
    </div>
    <!-- End -->


       <!-- Star STATISTIK SEKTORAL
    ============================================= -->
    {{-- <div id="statistik-sektoral">
        <div class="subscribe-area text-center text-light relative">
            <div class="container">
                <div class="subscribe-items">
                    <i class="flaticon-email"></i>
                    
                    <div class="fixed-shape-bottom">
                        <img src="landing/img/shape/14.png" alt="Shape">
                    </div>
                    
                    <div class="row align-center">
                        <div class="col-lg-12">
                            <h2>Data Statistik Sektoral</h2>

                            <div>
                                <ul class="list-group">
                                    @foreach ($jenis_data as $item)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span
                                                class="text-dark text-left text-bold">{{ $item->jenis_data . '  Tahun ' . $item->tahun }}</span>
                                            <span class="badge badge-info badge-pill">
                                                <a href="{{ route('landing.data.statistik', $item->uuid) }}"> Lihat
                                                    Data</a>
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <br>
                            <a href="{{ route('landing.tabel_data_statistik') }}"
                                class="btn btn-md btn-light effect wow fadeInUp smooth-menu" data-wow-delay="200ms">
                                Lihat Selengkapnya...
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- End STATISTIK SEKTORAL -->


    <!-- Start SKPD
    ============================================= -->
    <div id="data_skpd" class="our-features-area text-center default-padding">
        <!-- Fixed BG -->
        <div class="fixed-bg" style="background-image: url({{ asset('landing/img/shape/17.png') }});"></div>
        <!-- Fixed BG -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h2 class="area-title">Data Unit Kerja</h2>
                        <div class="devider"></div>
                        {{-- <p>
                            Outlived no dwelling denoting in peculiar as he believed. Behaviour excellent middleton be as it curiosity departure ourselves very extreme future. 
                        </p> --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="feature-items">
                <div class="row">
                    @foreach ($data_skpd as $item)
                        <!-- Single Item -->
                        <div class="single-item col-lg-4 col-md-6">
                            <a href="{{ route('landing.data.skpd', $item->uuid) }}">
                                <div class="item">
                                    <div class="icon">
                                        {{-- <i class="flaticon-home"></i> --}}
                                        <img src="{{ asset('img/buildings.png') }}" width="60" height="60"
                                            alt="">
                                    </div>
                                    <div class="info">
                                        <h4>{{ $item->nama_skpd }}</h4>
                                        {{-- <p>
                                            Passage weather as up am exposed. And natural related man subject eagerness.
                                        </p> --}}
                                    </div>
                                </div>
                            </a>

                        </div>
                        <!-- End Single Item -->
                    @endforeach
                </div>

                <a href="{{ route('landing.tabel_data_unit_kerja') }}"
                    class="btn btn-md btn-dark effect wow fadeInUp smooth-menu mb-5" data-wow-delay="200ms">
                    Lihat Selengkapnya...
                </a>
                <br>
            </div>
        </div>
    </div>
    <!-- End -->

       <!-- Start count skpd dan data statistik
    ============================================= -->
    <div class="fun-factor-area text-light mt-5">
        <div class="container">
            <div class="fun-fact-items text-center">
                <div class="row">
                    <div class="col-lg-6 col-md-6 item">
                        <div class="fun-fact">
                            <div class="timer" data-to="{{ $count_data_statistik }}" data-speed="2000">
                                {{ $count_data_statistik }}</div>
                            <span class="medium">Jumlah Data Statistik</span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 item">
                        <div class="fun-fact">
                            <div class="timer" data-to="{{ $skpd }}" data-speed="2000">{{ $skpd }}
                            </div>
                            <span class="medium">Jumlah Unit Kerja</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End -->


    <!-- Star GEOSPASIAL
    ============================================= -->
    {{-- <div id="geospasial" style="margin-top: -100px !important;">
        <div class="subscribe-area text-center text-light default-padding">
            <div class="container">
                <div class="subscribe-items" style="background: linear-gradient(97deg, rgb(74 128 243) 45%, rgba(0, 184, 255, 1) 100%);">
                    <i class="flaticon-email"></i>
                    
                    <div class="fixed-shape-bottom">
                        <img src="landing/img/shape/12.png" alt="Shape">
                    </div>
                    
                    <div class="row align-center">
                        <div class="col-lg-12">
                            <h2>Data Geospasial</h2>
                            <div>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">REFERENSI SPASIAL</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">BATAS WILAYAH</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">TRANSPORTASI</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">HIDROGAFI</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">HIPSOGRAFI</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">VEGETASI</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">LINGKUNGAN TERBANGUN</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">UTILITAS</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">GEOLOGI</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">TANAH</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">TOPONIMI</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">KADASTER</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">KEBENCANAAN</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">DATASET KHUSUS</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="text-dark text-left text-bold">PERENCANAAN</span>
                                        <span class="badge badge-info badge-pill">
                                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank"> Lihat
                                                Data</a>
                                        </span>
                                    </li>
                                    </li>
                                </ul>
                            </div>
                            <br>
                            <a href="https://geoportal.banjarmasinkota.go.id/WebPortal/Katalog/" target="_blank" class="btn btn-md btn-light effect wow fadeInUp smooth-menu" data-wow-delay="200ms">
                                Lihat Selengkapnya...
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- End GEOSPASIAL -->

       {{-- UNTUK PUBLIKASI --}}
       <div id="publikasi" class="blog-area default-padding-top bg-gray bottom-less">
        <!-- Shape -->
        {{-- <div class="fixed-shape-bottom">
            <img src="assets/img/shape/6.png" alt="Shape">
        </div> --}}
        <!-- End Shape -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h2>Publikasi</h2>
                        <div class="devider"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">

                @foreach ($publikasi as $item)
                    
                    <div class="single-item col-lg-4 col-md-6">
                        <div class="item" style="height: 500px;">
                            <div class="thumb" style="text-align: center;">
                                <iframe src="{{ asset('storage/publikasi/'. $item->file) }}" scrolling="no" style="border:1px solid black; pointer-events: none;" width="100%" height="200px"></iframe>
                                <div class="date">
                                    <strong>{{ date('d', strtotime($item->tanggal_rilis)) }}</strong> 
                                    <span>
                                        {{ \carbon\carbon::parse($item->tanggal_rilis)->translatedFormat('F') }}
                                        {{ \carbon\carbon::parse($item->tanggal_rilis)->translatedFormat('Y') }}
                                    </span>
                                </div>
                            </div>
                            <div class="info">
                                <div class="meta">
                                    <ul>
                                        {{-- <li>
                                            <a href="#"><i class="fas fa-calendar"></i>
                                                {{  substr('Mari kita belajar bahasa pemrograman PHP Bersama', -10, 20) }}    
                                            </a>
                                        </li> --}}
                                        <li>
                                            <span><i class="fas fa-file"></i>{{ $item->ukuran_file }}</span>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="modal" data-target="#download-publikasi" data-id="{{ $item->uuid }}" class="panel-publikasi">
                                                <i class="fas fa-download"></i>Unduh
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <h4 style="margin-bottom: 3px !important;">{{ $item->judul }}</h4>

                                <div style="font-size: 10.5px; font-weight: bold; line-height: 1.4; font-style: italic;">
                                    Produsen Data : {{ $item->skpd ? $item->skpd->nama_skpd : "" }}
                                </div>
                                
                                <p style="margin-top: 10px;">
                                    {{ Str::of($item->deskripsi)->limit(100) }}  
                                </p>
                            </div>
                        </div>
                    </div>

                @endforeach

            </div>

            <div style="text-align: center;">
                <a href="{{ route('publikasiIndex') }}"
                    class="btn btn-md btn-dark effect wow fadeInUp smooth-menu mb-5" data-wow-delay="200ms">
                    Lihat Selengkapnya...
                </a>
                <br>
            </div>

        </div>
    </div>

    {{-- MODAL DOWNLOAD PUBLIKASI --}}
    @include('modal-download-publikasi')


    {{-- INFOGRAFIS --}}
    <div id="infografis" class="team-area default-padding bottom-less">
        <!-- Shape -->
        <div class="fixed-shape" style="background-image: url(landing/img/shape/5.png);"></div>
        <!-- End Shape -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h2>Infografis</h2>
                        <div class="devider"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="team-items">
                <div class="row">
                    <!-- Single Item -->
                    @foreach ($infografis as $item)
                        
                        <div class="single-item col-lg-4 col-md-6">
                            <div class="item">
                                <div class="thumb">
                                    
                                    <img src="{{ asset('storage/infografis/'. $item->foto) }}" style="height: 400px !important; width: 100%" alt="Image" title="{{ $item->judul }}" class="disable-klik">
                                        {{-- <div class="hover-cap">{{ $item->judul }}</div> --}}
                                </div>
                                <div class="info" style="padding: 5px !important;">
                                    <a href="#" data-toggle="modal" data-target="#view-infografis" data-id="{{ $item->uuid }}" data-route="{{ route('infografisView') }}" class="panel-infografis">
                                        <span style="color: #1f86ae;">
                                            {{ $item->judul }}
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <!-- End Single Item -->

                </div>

                <div style="text-align: center;">
                    <a href="{{ route('infografisIndex') }}" class="btn btn-md btn-dark effect wow fadeInUp smooth-menu mb-5" data-wow-delay="200ms">
                        Lihat Selengkapnya...
                    </a>
                </div>
                <br>
                
            </div>
        </div>
    </div>

    {{-- MODAL VIEW INFOGRAFIS --}}
    @include('modal-view-infografis')
    @include('modal-download-infografis')
    @include('modal-survei-digital')
    

    <!-- Start Contact Area
    ============================================= -->
    {{-- <div id="contact" class="contact-area default-padding">
        <div class="container-fluid">
            <div class="site-heading text-center">
                <h2 class="area-title">Kontak</h2>
                <div class="devider"></div>
            </div>
            <div class="row align-center">
                <div class="col-lg info">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.0913841360752!2d114.58644656475776!3d-3.3275972975776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de423563c0a5a7d%3A0x624f8dfa580bac7e!2sDinas%20komunikasi%20informatika%20%26%20statistik!5e0!3m2!1sid!2sid!4v1660222370925!5m2!1sid!2sid"
                        width="80%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- End Contact Area -->

    <!-- Start Footer
    ============================================= -->
    {{-- MODAL SURVEI KEBUTUHAN DATA STATISTIK --}}
    @include('layouts.modal-survei')

    @include('layouts.landing_footer')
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
    <script src="{{ asset('landing/js/progress-bar.min.js') }}"></script>
    <script src="{{ asset('landing/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/js/count-to.js') }}"></script>
    <script src="{{ asset('landing/js/YTPlayer.min.js') }}"></script>
    <script src="{{ asset('landing/js/bootsnav.js') }}"></script>
    <script src="{{ asset('landing/js/main.js') }}"></script>

    @toastr_js
	@toastr_render

    <script>
        fetch("https://surveidigital.spbe.go.id/embed/survey/eyJzdXJ2ZXlfaWQiOjIsInNlcnZpY2VfaWQiOjI3MiwiaG9zdCI6Imh0dHBzOi8vc2F0dWRhdGEuYmFuamFybWFzaW5rb3RhLmdvLmlkIiwia2V5IjoibEpRb25OamcifQ==/embed/")
        .then(res => res.json())
        .then(res => {

            if(res.status === 200){
                document.getElementById("survey-container").innerHTML = res.data.form;
            }

        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (Session::has('publikasi_focus')) 
        <script>
            window.location.hash = '#publikasi';
        </script>
    @endif

    @if (Session::has('infografis_focus')) 
        <script>
            window.location.hash = '#infografis';
        </script>
    @endif

    @if (Session::has('kritiksaransukses')) 
        <script>
            Swal.fire({
                title: "Terimakasih atas kritik dan saran anda",
                text: " ",
                icon: "success",
                showConfirmButton: false,
                timer: 3000
            });

            window.location.hash = '#kritiksaran';
        </script>
    @endif

    @if (Session::has('kritiksaran_req_captcha')) 
        <script>
            Swal.fire({
                title: "Required Captcha",
                text: " ",
                icon: "error",
                showConfirmButton: false,
                timer: 3000
            });

            window.location.hash = '#kritiksaran';
        </script>
    @endif

    <script src="{{ asset('assets/axios.js') }}"></script>

    <script>
        // MODAL SURVEI KEBUTUHAN DATA STATISTIK
        $(function (){
            // $("#modal-survei").modal({backdrop: 'static', keyboard: false});
            // $("#modal-survei").modal('show');
            $("#modal-survei-digital").modal('show');
        });

        // PUBLIKASI
        $('.panel-publikasi').click(function() {
            var uuid = $(this).data('id');

            axios.post('{{ route('publikasiView') }}', {
                    id: uuid
                })
                .then(function(response) {
                    let data = response.data;

                    $("#input_judul_publikasi").val(data.judul);
                    $("#input_file_publikasi").val(data.file);
                    $('#download-publikasi').modal('show');
                });
        });

        // INFOGRAFIS
        $('.panel-infografis').click(function() {
            var uuid = $(this).data('id');

            axios.post('{{ route('infografisView') }}', {
                    id: uuid
                })
                .then(function(response) {
                    let data = response.data;
                    // let foto = data.foto;
                    
                    $("#title_view_infografis").html(data.judul)
                    $("#input_foto_infografis").val(data.foto)
                    $("#input_judul_infografis").val(data.judul)

                    var src = '{{ asset("storage/infografis/:foto") }}';
                    src = src.replace(':foto', data.foto);
                    console.log(src);
                    $("#foto_infografis").attr("src", src);
                    $("#form_lihat_infografis").attr("action", src);


                    $('#view-infografis').modal('show');
                });
        });


        $("#form-download-publikasi").submit(function (e) {
            $('#download-publikasi').modal('hide');
        });


        $("#form-download-infografis").submit(function () {
            $('#view-infografis').modal('hide');
        });

        $("#download-infografis").on('shown.bs.modal', function (e) {
            $('#view-infografis').modal('hide');
        });
    </script>

</body>

</html>
