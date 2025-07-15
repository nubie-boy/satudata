@extends('layouts.landing-main')
@push('css')
    <style>
        table thead tr th {
            text-align: center;
            vertical-align: middle !important;
        }

        table tbody tr td {
            vertical-align: top !important;
        }

        .blog-area .item .info a.btn {
            margin-top: 0px !important;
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
                    <h1>Data Statistik</h1>
                    <ul class="breadcrumb">
                        <li><a href="/"><i class="fas fa-home"></i> Beranda</a></li>
                        <li><a href="#">Data Statistik</a></li>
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
                                    
                                    <h3>
                                        Tabel Data Statistik
                                    </h3>
                                    <hr>
                                    <p>
                                        <div class="table-responsive">
											<table id="datable_1" width="99%" class="table table-hover table-bordered table-striped display" >
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Judul Data</th>
                                                        <th>Unit Kerja</th>
                                                        <th>Tahun</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data as $item)
                                                        <tr align="center">
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td align="left">{{ $item->jenis_data }}</td>
                                                            <td>{{ $item->skpd->nama_skpd }}</td>
                                                            <td>{{ $item->tahun }}</td>
                                                            <td>
                                                                @if ($item->data_attribute->count() > 0)
                                                                    <a href="{{ route('landing.data.statistik', $item->uuid) }}" class="btn btn-outline-info btn-xs">Detail</a>
                                                                @endif
                                                            </td>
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