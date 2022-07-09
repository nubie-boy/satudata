<div id="setting-grafik" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Pengaturam tampilan grafik</h5>
                </div>
                <form id="form-grafik" method="POST" action="{{ route('admin.data_statistik_simpan_grafik', $jenis_data->id) }}">
                   @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="control-label mb-10">Label</label>
                            <select name="nama_label" class="form-control select2" required>
                                <option value="" selected disabled>Pilih</option>
                                @foreach ($jenis_data->data_attribute as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_attribute }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="control-label mb-10">Dataset</label>
                            <select name="dataset" class="form-control select2" required>
                                <option value="" selected disabled>Pilih</option>
                                @foreach ($jenis_data->data_attribute as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_attribute }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btn-submit" class="btn btn-primary"><i class="fa fa-save" id="icon-submit"></i> Simpan</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
                    </div>

                </form>
            </div>
        </div>
    </div>