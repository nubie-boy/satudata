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
                    <h1>E-Walidata</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">E-Walidata</a></li>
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
                                    
                                    {{-- <h3>
                                        Data Statistik Sektoral SIPD E-Walidata
                                    </h3> --}}

                                    <div class="row">
                                        <div class="col-md-8">
                                            {{-- <span style="font-size: 20px; font-weight: bold;">
                                                Data Statistik Sektoral SIPD E-Walidata
                                            </span> --}}
                                            <h3>
                                                Data Statistik Sektoral SIPD E-Walidata
                                            </h3>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div style="float: right;">
                                                {{-- <a href="" class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#download-pdf" data-tooltip="tooltip" data-placement="top" title="Unduh PDF">
                                                    <i class="fa fa-file-pdf"></i>
                                                </a> --}}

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
                                        @include('download-ewalidata.modal-download-json')

                                    <hr>

                                    <form action="{{ route('EwalidataFilter') }}" method="GET">
                                        @csrf

                                        <div class="input-group mb-5 mt-3" style="justify-content: center;">
                                            <div class="input-group-prepend">
                                                <label class="input-group-text" style="color: white; background-color: #4ac4f3" for="inputGroupSelect01">Bidang Urusan</label>
                                            </div>

                                            <select name="kodebidang" class="form-control select2" style="width: 75%">
                                                <option value="all" selected>Semua Bidang Urusan</option>
                                                @foreach ($bidangurusan as $bidang)
                                                    <option value="{{ $bidang->kodebidang }}" {{ $uraibidang == $bidang->uraibidang ? "selected" : "" }}>{{ $bidang->kodebidang.' - '.$bidang->uraibidang }}</option>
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

                                    @if($uraibidang != '')
                                        <div class="mt-2 mb-5" style="text-align: center; font-weight: bold; font-size: 20px; color: black;">
                                            Menampilkan  Data Statistik Sektoral SIPD E-Walidata Berdasarkan Bidang <br> <u>{{ $uraibidang }}</u>
                                        </div>
                                        <hr>
                                    @endif
                                      
                                    <p>
                                        <div class="table-responsive">
                                            <table id="datable_1" style="width: 99.8% !important;" class="table table-bordered table-striped display">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Kode SSD</th>
                                                        <th>Uraian</th>
                                                        <th>Satuan</th>
                                                        <th>2020</th>
                                                        <th>2021</th>
                                                        <th>2022</th>
                                                        <th>2023</th>
                                                        <th>2024</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($ewalidata as $item)
                                                        <tr align="center">
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td align="left">{{ $item->kodeindikator }}</td>
                                                            <td align="left">{{ $item->uraian_indikator }}</td>
                                                            <td>{{ $item->satuan }}</td>
                                                            <td>{{ $item->data_2020 }}</td>
                                                            <td>{{ $item->data_2021 }}</td>
                                                            <td>{{ $item->data_2022 }}</td>
                                                            <td>{{ $item->data_2023 }}</td>
                                                            <td>{{ $item->data_2024 }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </p>
                                                                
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