<div id="edit-setting-grafik" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Edit pengaturan tampilan grafik</h5>
                </div>
                <form id="form-edit-grafik" method="POST" action="">
                   @csrf
                   @method('PUT')
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="control-label mb-10">Label</label>
                            <select name="nama_label" id="nama_label" class="form-control select2" required>
                                @foreach ($jenis_data->data_attribute as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_attribute }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="control-label mb-10">Dataset</label>
                            <select name="dataset" id="dataset" class="form-control select2" required>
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