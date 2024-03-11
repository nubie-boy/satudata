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
                <h5 class="txt-dark">Jenis Data</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li><span>Jenis Data</span></li>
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
                            <h6 class="panel-title txt-dark">Ringkasan Metadata</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">
                                <form class="form-horizontal" action="{{ route('admin.jenis_data_update', $data->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">No. Rekomendasi Statistik</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="no_rekomendasi_statistik"
                                                value="{{ $data->no_rekomendasi_statistik }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Judul Data</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="jenis_data"
                                                value="{{ $data->jenis_data }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Bidang Urusan</label>
                                        <div class="col-sm-10">
                                            <select name="bidang_urusan_id" class="form-control select2"
                                                data-placeholder="Pilih" required>
                                                <option value=""></option>
                                                @foreach ($bidang_urusan as $item)
                                                    <option value="{{ $item->id }}"{{ $data->bidang_urusan_id == $item->id ? 'selected' : '' }}>{{ $item->bidang_urusan }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Tahun</label>
                                        <div class="col-sm-10">
                                            <select name="tahun" class="form-control" required>
                                                @for ($i = date('Y'); $i > 2000; $i--)
                                                    <option value="{{ $i }}"
                                                        {{ $data->tahun == $i ? 'selected' : '' }}>{{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Penyelenggara</label>
                                        <div class="col-sm-10">
                                            <select name="skpd_id" class="form-control select2"
                                                data-placeholder="Pilih SKPD" required>
                                                <option value=""></option>
                                                @foreach ($skpd as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ $data->skpd_id == $item->id ? 'selected' : '' }}>
                                                        {{ $item->nama_skpd }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Alamat Penyelenggara</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="alamat_penyelenggara"
                                                value="{{ $data->alamat_penyelenggara }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Penanggung Jawab</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="penanggung_jawab"
                                                value="{{ $data->penanggung_jawab }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Jabatan Penanggung Jawab</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="jabatan_penanggung_jawab"
                                                value="{{ $data->jabatan_penanggung_jawab }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Tujuan Kegiatan</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="tujuan_kegiatan"
                                                value="{{ $data->tujuan_kegiatan }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Frekuensi Penyelenggaraan</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="frekuensi_penyelenggaraan"
                                                value="{{ $data->frekuensi_penyelenggaraan }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Frekuensi Pengumpulan Data</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="frekuensi_pengumpulan_data"
                                                value="{{ $data->frekuensi_pengumpulan_data }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Variabel Utama</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="variabel_utama"
                                                value="{{ $data->variabel_utama }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Cakupan Wilayah</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="cakupan_wilayah"
                                                value="{{ $data->cakupan_wilayah }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Cara Pengumpulan Data</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="cara_pengumpulan_data"
                                                value="{{ $data->cara_pengumpulan_data }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Petugas Pengumpulan Data</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="petugas_pengumpulan_data"
                                                value="{{ $data->petugas_pengumpulan_data }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0" style="text-align: center;">
                                        <button type="submit" id="btn-submit"
                                            class="btn btn-primary btn-icon left-icon">
                                            <i class="fa fa-save" id="icon-submit"></i> Simpan
                                        </button>
                                        <a href="{{ route('admin.jenis_data') }}"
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
