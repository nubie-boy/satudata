@extends('layouts.landing-main')
@push('css')
    <style>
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

        .tes-container {
            overflow: hidden; 
            height: 250px;
            position: relative;
        }

        .tes-container:hover .tes-hover {
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            text-align: center;
            color: white;
            font-weight: bold;
        }

        .tes-hover {
            position: absolute;
            left: 15px;
            right: 15px;
            font-size: 15px;
            line-height: 1.2;
            padding: 7px;
        }

        .disable-klik {
            pointer-events: none;
            -webkit-touch-callout: none;
        }
    </style>
@endpush

@section('konten')

    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow dark bg-cover text-center text-light" style="background-image: url({{ asset('landing/img/shape/5.png')}});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Infografis</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">Infografis</a></li>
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
                                        <h3>Data Infografis</h3>

                                        <form class="form-inline mb-2" action="{{ route('infografisCari') }}" method="GET">
                                            <input class="form-control mr-sm-2" style="min-height: 35px" type="text" placeholder="Cari judul infografis..." name="k">
                                            <button class="btn mb-2 my-sm-0" type="submit" style="background-color: #4ac4f3" title="Cari">
                                                <i class="fa fa-search text-white"></i>
                                            </button>

                                            <a href="{{ route('infografisIndex') }}" class="btn btn-success mb-2 my-sm-0 ml-1" title="Tampilkan semua data"><i class="fa fa-list"></i></a>
                                        </form>
                                    </div>

                                    @if (isset($keyword))
                                        <h5 style="font-style: italic;">Menampilkan hasil pencarian : <br> <u>{{ $keyword }}</u></h5> 
                                    @endif

                                    <hr>
                                    <div class="row mb-2">
                                        @foreach ($data as $item)
                                            <div class="col-md-2 mt-3 mb-2 tes-container">
                                                <img src="{{ asset('storage/infografis/'. $item->foto) }}" class="disable-klik" style="width: 100%; height: 250px" alt="">
                                                <div class="tes-hover">
                                                    <a href="#" data-toggle="modal" data-target="#view-infografis" data-id="{{ $item->uuid }}" data-route="{{ route('infografisView') }}" class="panel-infografis" style="color: white;">
                                                        {{ $item->judul }}
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <hr>
                                    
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
                                                        <a class="page-link" title="Halaman sebelumnya" href="{{ $data->previousPageUrl() }}">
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
                                                            <a class="page-link" title="Halaman selanjutnya" href="{{ $data->nextPageUrl() }}">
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

                        {{-- MODAL VIEW INFOGRAFIS --}}
                        @include('modal-view-infografis')
                        @include('modal-download-infografis')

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

@endsection

@push('script')
    <script>
        $(function () {
            $('.select2').select2({
                allowClear: true,
            });
        });
    </script>


    <script>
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

        $("#btn-submit-infografis").click(function () {
            $('#view-infografis').modal('hide');
        });

        $("#download-infografis").on('shown.bs.modal', function (e) {
            $('#view-infografis').modal('hide');
        });
    </script>
@endpush