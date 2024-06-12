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
                <h5 class="txt-dark">Publikasi</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li><span>Publikasi</span></li>
                    <li class="active"><span>Tambah</span></li>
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
                            <h6 class="panel-title txt-dark">Tambah Data Publikasi</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">
                                <form class="form-horizontal" action="{{ route('admin.publikasiSimpan') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Judul</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="judul" value="{{ old('judul') }}">
                                            @error('judul')
                                                <small style="font-size: 12px; color: red; font-style: italic;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Produsen Data</label>
                                        <div class="col-sm-10">
                                            <select name="skpd_id" class="form-control select2" data-placeholder="Pilih" required>
                                                <option value=""></option>
                                                @foreach ($skpd as $item)
                                                    <option value="{{ $item->id }}" {{ old('skpd_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_skpd }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Tanggal Rilis</label>
                                        <div class="col-sm-10">
                                            <input type="date" class="form-control" name="tanggal_rilis" value="{{ old('tanggal_rilis', date('Y-m-d')) }}">
                                            @error('tanggal_rilis')
                                                <small style="font-size: 12px; color: red; font-style: italic;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">Deskripsi</label>
                                        <div class="col-sm-10">
                                            <textarea name="deskripsi" rows="10" class="form-control">{{ old('deskripsi') }}</textarea>
                                            @error('deskripsi')
                                                <small style="font-size: 12px; color: red; font-style: italic;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label mb-10 col-sm-2">
                                            File
                                            <span style="font-size: 10px; font-style: italic; color: red;">*(pdf)</span>
                                        </label>
                                        <div class="col-sm-10">
                                            <input type="file" name="foto" class="form-control" />
                                            @error('foto')
                                                <small style="font-size: 12px; color: red; font-style: italic;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group mb-0" style="text-align: center;">
                                        <button type="submit" id="btn-submit"
                                            class="btn btn-primary btn-icon left-icon">
                                            <i class="fa fa-save" id="icon-submit"></i> Simpan
                                        </button>
                                        <a href="{{ route('admin.publikasiIndex') }}"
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
