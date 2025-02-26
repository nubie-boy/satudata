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
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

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

                                        <form class="form-inline mb-2" action="{{ route('publikasiCari') }}" method="GET">
                                            <input class="form-control mr-sm-2" style="min-height: 35px" type="text" placeholder="Cari judul publikasi..." name="k">
                                            <button class="btn mb-2 my-sm-0" type="submit" style="background-color: #4ac4f3" title="Cari">
                                                <i class="fa fa-search text-white"></i>
                                            </button>

                                            <a href="{{ route('publikasiIndex') }}" class="btn btn-success mb-2 my-sm-0 ml-1" title="Tampilkan semua data"><i class="fa fa-list"></i></a>
                                          </form>
                                    </div>

                                    @if (isset($keyword))
                                        <h5 style="font-style: italic;">Menampilkan hasil pencarian : <br> <u>{{ $keyword }}</u></h5> 
                                    @endif

                                    <hr>
                                    @foreach ($data as $item)
                                        <div class="row mb-2">
                                            <div class="col-md-2 mt-3">
                                                {{-- <img src="{{ asset('storage/publikasi/'. $item->file) }}" width="700px" height="280px"> --}}
                                                <iframe src="{{ asset('storage/publikasi/'. $item->file) }}" style="border:1px solid black; pointer-events: none;" width="149px" height="200px"></iframe>
                                                
                                                <a href="#" data-toggle="modal" data-target="#download-publikasi" data-id="{{ $item->uuid }}" class="panel-publikasi btn btn-block" style="background-color: #4ac4f3; color: white; margin-top: -4px;">
                                                    Unduh Publikasi
                                                </a>
                                            </div>

                                            <div class="col-md-10 mt-2">
                                                <h4 style="text-decoration: underline;">{{ $item->judul }}</h4>

                                                <small style="font-size: 11px;">
                                                    Produsen Data : {{ $item->skpd ? $item->skpd->nama_skpd : "" }}

                                                    <span class="line-br">Tanggal Rilis : {{ \carbon\carbon::parse($item->tanggal_rilis)->translatedFormat('d M Y') }}</span>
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


                                    <div style="margin-top: 2px; display: flex; justify-content: space-between;">
                                        <span>Total data : {{ $data->total() }}</span>
                                        <span>Data per halaman : {{ $data->perPage() }}</span>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 pagi-area text-center">
                                            <nav aria-label="navigation">
                                                <ul class="pagination">
            
                                                    {{-- PREVIOUS PAGE --}}
                                                    @if ($data->onFirstPage())
                                                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-double-left"></i></a></li>
                                                    @else
                                                    <li class="page-item">
                                                        <a class="page-link" title="Halaman sebelumnya" href="{{ $jenis_data->previousPageUrl() }}">
                                                            <i class="fas fa-angle-double-left"></i>
                                                        </a>
                                                    </li>
                                                    @endif
                                                    
            
                                                    {{-- PAGINATION LINKS --}}
                                                    @foreach ($data->links()->elements as $element)
                                                        @if (is_string($element))
                                                            <span class="dots">{{ $element }}</span>
                                                        @elseif (is_array($element))
                                                            @foreach ($element as $page => $url)
                                                                @if ($page == $data->currentPage())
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
                                                    @if ($data->hasMorePages())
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
                                        Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}
                                    </div>
                                                                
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

    {{-- MODAL DOWNLOAD PUBLIKASI --}}
    @include('modal-download-publikasi')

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
    
    <script src="{{ asset('assets/axios.js') }}"></script>

    <script>
        $(function () {
            $('.select2').select2({
                allowClear: true,
            });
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

        $("#btn-submit-publikasi").click(function () {
            $('#download-publikasi').modal('hide');
        });
    </script>

</body>
</html>