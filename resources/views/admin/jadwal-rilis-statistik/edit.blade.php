@extends('layouts.admin')
@push('css')
    <style>
        .form-horizontal .control-label {
            text-align: left !important;
        }
    </style>
@endpush
@section('content')
    <div class="container">

        <!-- Title -->
        <div class="row heading-bg">
            <div class="col-lg-8 col-md-4 col-sm-4 col-xs-12">
                <h5 class="txt-dark">Jadwal Rilis Statistik</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li><span>Jadwal Rilis Statistik</span></li>
                    <li class="active"><span>Edit</span></li>
                </ol>
            </div>
            <!-- /Breadcrumb -->
        </div>
        <!-- /Title -->

        <!-- Row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Form edit</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">
                                <form class="form-horizontal" action="{{ route('admin.jadwalRilisStatistikUpdate', $data->uuid) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Kegiatan Statistik Sektoral</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="kegiatan_statistik_sektoral"
                                                value="{{ $data->kegiatan_statistik_sektoral }}">
                                            
                                            @error('kegiatan_statistik_sektoral')
                                                <small style="font-style: italic; color:red; font-size: 12px;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">SKPD</label>
                                        <div class="col-sm-10">
                                            <select name="nama_skpd" class="form-control select2" data-placeholder="Pilih SKPD">
                                                <option value=""></option>
                                                @foreach ($skpd as $item)
                                                    <option value="{{ $item->nama_skpd }}" {{ $data->nama_skpd == $item->nama_skpd ? 'selected' : '' }}>{{ $item->nama_skpd }}</option>
                                                @endforeach
                                            </select>

                                            @error('nama_skpd')
                                                <small style="font-style: italic; color:red; font-size: 12px;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Frekuensi Penyelenggaraan</label>
                                        <div class="col-sm-10">
                                            {{-- <select name="frekuensi_penyelenggaraan" class="form-control">
                                                <option value="" selected disabled>Pilih</option>
                                                    <option value="Tahunan" {{ $data->frekuensi_penyelenggaraan == 'Tahunan' ? 'selected' : '' }}>Tahunan</option>
                                                    <option value="Semesteran" {{ $data->frekuensi_penyelenggaraan == 'Semesteran' ? 'selected' : '' }}>Semesteran</option>
                                                    <option value="Triwulanan" {{ $data->frekuensi_penyelenggaraan == 'Triwulanan' ? 'selected' : '' }}>Triwulanan</option>
                                                    <option value="Bulanan" {{ $data->frekuensi_penyelenggaraan == 'Bulanan' ? 'selected' : '' }}>Bulanan</option>
                                            </select> --}}

                                            <input type="text" class="form-control" name="frekuensi_penyelenggaraan" value="{{ $data->frekuensi_penyelenggaraan }}">

                                            @error('frekuensi_penyelenggaraan')
                                                <small style="font-style: italic; color:red; font-size: 12px;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">No. Rekomendasi Statistik</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="no_rekomendasi_statistik" value="{{ $data->no_rekomendasi_statistik }}">
                                            
                                            @error('no_rekomendasi_statistik')
                                                <small style="font-style: italic; color:red; font-size: 12px;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Tanggal Rilis</label>
                                        <div class="col-sm-10">
                                            <input type="date" class="form-control" name="tanggal_rilis" value="{{ $data->tanggal_rilis }}">

                                            @error('tanggal_rilis')
                                                <small style="font-style: italic; color:red; font-size: 12px;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group mb-0" style="text-align: center;">
                                        <button type="submit" id="btn-submit"
                                            class="btn btn-primary btn-icon left-icon">
                                            <i class="fa fa-save" id="icon-submit"></i> Simpan
                                        </button>
                                        <a href="{{ route('admin.jadwalRilisStatistikIndex') }}"
                                            class="btn btn-default btn-icon left-icon"> <i
                                                class="fa fa-arrow-circle-left"></i>
                                            Kembali
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Row -->
    </div>
@endsection
@push('script')
    <script>
        $("form").submit(function(e) {
            $("#icon-submit").attr("class", 'fa fa-spinner fa-spin');
            $("#btn-submit").attr("disabled", true);
            return true;
        });
    </script>
@endpush
