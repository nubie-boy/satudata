@extends('layouts.landing-main')
@push('css')
    <style>
        table thead tr th {
            text-align: center;
            vertical-align: middle !important;
        }

        table tbody tr td {
            vertical-align: middle !important;
        }

        .select2-container .select2-selection--single {
            height: 40px !important;
            padding-top: 4px;
        }

        /* .select2-container {
            width: 100% !important;
        } */
    </style>
@endpush

@section('konten')
    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow dark bg-cover text-center text-light" style="background-image: url({{ asset('landing/img/shape/5.png')}});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Renduk</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">Renduk</a></li>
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
                                    <div class="row">
                                        {{-- <div class="col-md-12"> --}}
                                            <h3>
                                                Data Renduk
                                            </h3>
                                        {{-- </div> --}}

                                        {{-- <div class="col-md-4 mb-3">
                                            <div style="float: right;">
                                                <a href="" class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#download-pdf" data-tooltip="tooltip" data-placement="top" title="Unduh PDF">
                                                    <i class="fa fa-file-pdf"></i>
                                                </a>

                                                <a href="" class="btn btn-outline-success btn-xs" data-toggle="modal" data-target="#download-excel" data-tooltip="tooltip" data-placement="top" title="Unduh Excel">
                                                    <i class="fa fa-file-excel"></i>
                                                </a>

                                                <a href="" class="btn btn-outline-dark btn-xs" data-toggle="modal" data-target="#download-json" data-tooltip="tooltip" data-placement="top" title="Unduh JSON">
                                                    <i class="fa fa-file-code"></i>
                                                </a>

                                                <a href="" class="btn btn-outline-success btn-xs" data-toggle="modal" data-target="#download-csv" data-tooltip="tooltip" data-placement="top" title="Unduh CSV">
                                                    <i class="fa fa-file-csv"></i>
                                                </a>
                                            </div>
                                        </div>

                                        @include('download-ewalidata.modal-download-excel')
                                        @include('download-ewalidata.modal-download-csv')
                                        @include('download-ewalidata.modal-download-json') --}}

                                        <hr>

                                        <form action="{{ route('landing.rendukFilter.index') }}" method="GET">
                                            <div class="input-group mb-5 mt-3" style="justify-content: center;">
                                                <div class="input-group-prepend">
                                                    <label class="input-group-text" style="color: white; background-color: #4ac4f3" for="inputGroupSelect01">Unit Kerja</label>
                                                </div>

                                                <select name="skpd" class="form-control select2" style="width: 900px;" data-placeholder="--Pilih Unit Kerja--" required>
                                                    <option value=""></option>
                                                    <option value="all">Semua Unit Kerja</option>
                                                    @foreach ($skpd as $item)
                                                        <option value="{{ $item->nama_skpd }}" @if (request()->query('skpd')) {{ request()->query('skpd') == $item->nama_skpd ? 'selected' : '' }} @endif >{{ $item->nama_skpd }}</option>
                                                    @endforeach
                                                </select>

                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-xs" style="background-color: #4ac4f3">
                                                        <i class="fa fa-filter" style="color: white;"></i>
                                                        <span style="color: white;">Filter</span>
                                                    </button>
                                                </div>
                                            </div> 
                                        </form>

                                        @if (request()->query('skpd'))
                                            <div class="mt-2 mb-5 text-center" style="font-weight: bold; font-size: 20px; color: black; margin: auto;">
                                                Menampilkan Data Renduk dari <br> <u>{{ request()->query('skpd') }}</u>
                                            </div>
                                            <hr>
                                        @endif
                                        
                                        <p>
                                            <div class="table-responsive">
                                                <table id="tabel-data" style="width: 99.8% !important;" class="table table-bordered table-striped display">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Nama Data</th>
                                                            <th>Unit Kerja</th>
                                                            <th>Produsen Data</th>
                                                            <th>Klasifikasi Data</th>
                                                            <th>Satuan</th>
                                                            <th>2025</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($data as $item)
                                                            <tr>
                                                                <td align="center">{{ $loop->iteration }}</td>
                                                                <td>
                                                                    {{ $item->nama_data }}
                                                                </td>
                                                                <td>
                                                                    {{ $item->renduk->skpd->nama_skpd }}
                                                                </td>
                                                                <td>
                                                                    {{ $item->produsen_data }}
                                                                </td>
                                                                <td>
                                                                    {{ $item->klasifikasi_data }}
                                                                </td>
                                                                <td>
                                                                    {{ $item->satuan }}
                                                                </td>
                                                                <td align="center">
                                                                    {{ str_replace('.', ',', $item->nilai_2025) }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>

                                                @if (request()->query('skpd'))
                                                    <div style="display: flex;">
                                                        <span style="font-weight: bold; color: black; font-size: 16px;">Jumlah data : {{ $data->count() }}</span>
                                                    </div>
                                                @else
                                                    <div style="display: flex; justify-content: space-between;">
                                                        <span style="font-weight: bold; color: black; font-size: 16px;">Data per halaman : {{ $data->perPage() }}</span>
                                                        <span style="font-weight: bold; color: black; font-size: 16px;">Jumlah semua data : {{ $data->total() }}</span>
                                                    </div>

                                                    {{-- PAGINATE LINK --}}
                                                    <div class="row">
                                                        <div class="col-md-12 pagi-area text-center">
                                                            <nav aria-label="navigation">
                                                                <ul class="pagination pagination-lg">

                                                                    {{-- PREVIOUS PAGE --}}
                                                                    @if ($data->onFirstPage())
                                                                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-left"></i></a></li>
                                                                    @else
                                                                    <li class="page-item">
                                                                        <a class="page-link" title="Halaman sebelumnya" href="{{ $data->previousPageUrl() }}">
                                                                            <i class="fas fa-angle-left"></i>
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
                                                                                <i class="fas fa-angle-right"></i>
                                                                            </a>
                                                                        </li>
                                                                    @else
                                                                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-right"></i></a></li>
                                                                    @endif
                                                                </ul>
                                                            </nav>
                                                        </div>
                                                    </div>

                                                @endif

                                            </div>
                                        </p>
                                    </div>                                                                                             
                                </div>
                            </div>
                        </div>

                        <!-- Start Post Pagination -->
                        <div class="post-pagi-area" style="float: left !important;">
                            <a href="/">
                                <i class="fas fa-angle-double-left"></i> Beranda
                            </a>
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
        $("#orm-ewalidata-excel").submit(function () {
            $('#download-excel').modal('hide');
        });

        $("#orm-ewalidata-csv").submit(function () {
            $('#download-csv').modal('hide');
        });

        $("#orm-ewalidata-json").submit(function () {
            $('#download-json').modal('hide');
        });
    </script>
@endpush