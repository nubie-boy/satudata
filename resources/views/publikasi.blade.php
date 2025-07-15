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
    </style>
@endpush

@section('konten')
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

@endsection

@push('script')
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
@endpush