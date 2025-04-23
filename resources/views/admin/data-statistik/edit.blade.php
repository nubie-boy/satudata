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
                <h5 class="txt-dark">Edit Data Statistik <br> {{ $jenis_data->jenis_data }}</h5>
            </div>
            <!-- Breadcrumb -->
            <div class="col-lg-4 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="#">Dashboard</a></li>
                    <li><span>Data Statistik</span></li>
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
                                <form action="{{ route('admin.data_statistik_update', [$jenis_data->uuid, $kode_input]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    @foreach ($data as $item)
                                        <input type="hidden" class="form-control" name="id[]"
                                            value="{{ $item->id }}">

                                        @if ($item->attribute_detail)
                                            <div class="form-group">
                                                <label class="control-label mb-10 text-left">{{ $item->attribute_detail->detail_attribute }}</label>

                                                @if ($item->attribute_detail->tipe_data == 'number')
                                                    <input type="text" class="form-control money" value="{{ format_rupiah($item->input) }}">
                                                    <input type="hidden" class="form-control rupiahasli" name="input[]" value="{{ format_rupiah($item->input) }}">
                                                @else
                                                    <input type="text" class="form-control" name="input[]" value="{{ $item->input }}" required>
                                                @endif
                                            </div>

                                        {{-- @elseif ($item->attribute->tipe_data == 'skpd')
                                            <div class="form-group">
                                                <label class="control-label mb-10 text-left">{{ $item->attribute->nama_attribute }}</label>
                                                <select name="input[]" class="form-control select2" required>
                                                    @foreach ($list_skpd as $skpd)
                                                        <option value="{{ $skpd->nama_skpd }}" {{ $skpd->nama_skpd == $item->input ? 'selected' : '' }}>{{ $skpd->nama_skpd }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                        @elseif ($item->attribute->tipe_data == 'kelurahan')
                                            <div class="form-group">
                                                <label class="control-label mb-10 text-left">{{ $item->attribute->nama_attribute }}</label>
                                                <select name="input[]" class="form-control select2" required>
                                                    @foreach ($kelurahan as $kel_data)
                                                        <optgroup label="-- Kecamatan {{ $kel_data['kecamatan'] }} --">
                                                        @foreach ($kel_data['kelurahan'] as $kel)
                                                            <option value="{{ $kel }}" {{ $kel == $item->input ? 'selected' : '' }}>{{ $kel }}</option>
                                                        @endforeach
                                                    @endforeach
                                                </select>
                                            </div> --}}
                                            
                                        @else
                                            <div class="form-group">
                                                <label class="control-label mb-10 text-left">{{ $item->attribute->nama_attribute }}</label>
                                                
                                                @if ($item->attribute->tipe_data == 'number')
                                                    <input type="text" class="form-control money" value="{{ format_rupiah($item->input) }}">
                                                    <input type="hidden" class="form-control rupiahasli" name="input[]" value="{{ format_rupiah($item->input) }}">
                                                @else
                                                    <input type="text" class="form-control" name="input[]" value="{{ $item->input }}" required>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach

                                    {{-- @foreach ($jenis_data->data_attribute as $attribute)

                                    @if ($attribute->tipe_data == 'pilihan')
                                    <div class="form-group">
                                        <label class="control-label mb-10 text-left">{{ $attribute->nama_attribute }}</label>
                                    </div>

                                    
                                    @foreach ($attribute->attribute_detail as $item)
                                    <div class="form-group">
                                        <label class="control-label mb-10 text-left">{{ $item->detail_attribute }}</label>
                                            <input type="hidden" name="attribute_id[]" value="{{ $attribute->id }}">
                                            <input type="hidden" name="attribute_detail_id[]" value="{{ $item->id }}">
                                            <input type="{{ $item->tipe_data }}" class="form-control" name="input[]" required>
                                    </div>
                                        @endforeach
                                        
                                    @else
                                        <div class="form-group">
                                            <label class="control-label mb-10 text-left">{{ $attribute->nama_attribute }}</label>
                                            <input type="hidden" name="attribute_id[]" value="{{ $attribute->id }}">
                                            <input type="hidden" name="attribute_detail_id[]" value="">
                                            <input type="{{ $attribute->tipe_data  }}" class="form-control" name="input[]" required>
                                        </div>
                                    @endif
                                @endforeach --}}


                                    <div class="form-group mb-0" style="text-align: center;">
                                        <button type="submit" id="btn-submit" class="btn btn-primary btn-icon left-icon">
                                            <i class="fa fa-save" id="icon-submit"></i> Simpan
                                        </button>
                                        <a href="{{ route('admin.data_statistik', $jenis_data->uuid) }}"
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
        // FORMAT ANGKA DESIMAL DAN RUPIAH
        document.querySelectorAll('.money').forEach(function(input) {
            input.addEventListener('input', function () {
                let value = this.value.replace(/[^0-9,]/g, '');
                let parts = value.split(',');

                let number = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                this.value = parts[1] !== undefined ? number + ',' + parts[1] : number;

                // Kirim ke input lain angka murninya
                const cleanVal = value.replace(',', '.'); // ubah koma ke titik
                const floatVal = parseFloat(cleanVal);

                // Cari input target terdekat
                const hiddenInput = this.closest('div')?.querySelector('.rupiahasli');
                if (hiddenInput) {
                    hiddenInput.value = isNaN(floatVal) ? '' : floatVal;
                }
            });

            input.addEventListener('blur', function () {
                let val = this.value.replace(/[^0-9,]/g, '');
                if (val) {
                    let parts = val.split(',');
                    let number = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    this.value = number + (parts[1] !== undefined ? ',' + parts[1] : '');
                }
            });
        });
        
        
        $("form").submit(function(e) {
            $("#icon-submit").attr("class", 'fa fa-spinner fa-spin');
            $("#btn-submit").attr("disabled", true);
            return true;
        });
    </script>
@endpush
