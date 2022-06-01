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
            <h5 class="txt-dark">Jumlah Anggota DPRD Menurut Asal Partai Politik dan Jenis Kelamin di Kota Banjarmasin</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li><span>DPRD</span></li>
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
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="form-wrap">
                            <form class="form-horizontal" action="{{ route('admin.dprd.jml_anggota_pp_jk_update', $data->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 col-sm-2">Partai Politik</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="partai_politik" required value="{{ $data->partai_politik }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label mb-10 col-sm-2">Jumlah Laki-laki</label>
                                    <div class="col-sm-10"> 
                                        <input type="number" class="form-control" name="jk_laki_laki" required value="{{ $data->jk_laki_laki }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label mb-10 col-sm-2">Jumlah Perempuan</label>
                                    <div class="col-sm-10"> 
                                        <input type="number" class="form-control" name="jk_perempuan" required value="{{ $data->jk_perempuan }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label mb-10 col-sm-2">Tahun</label>
                                    <div class="col-sm-10">
                                        <select name="tahun" class="form-control" required>
                                            @for ($i = date('Y'); $i > 2000; $i--)
                                                <option value="{{ $i }}" {{ $data->tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group mb-0" style="text-align: center;">
                                    <button type="submit" id="btn-submit" class="btn btn-primary btn-icon left-icon">
                                        <i class="fa fa-save" id="icon-submit"></i> Simpan
                                    </button>
                                    <a href="{{ route('admin.dprd.jml_anggota_pp_jk') }}" class="btn btn-default btn-icon left-icon"> <i class="fa fa-arrow-circle-left"></i>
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
        $("form").submit(function (e) {
            $("#icon-submit").attr("class", 'fa fa-spinner fa-spin');
            $("#btn-submit").attr("disabled", true);
            return true;
        });
    </script>
@endpush