<div id="edit-catatan" class="modal fade" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
        <div class="modal-dialog" style="width: 1024px !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Edit Catatan</h5>
                </div>
                <form id="form-catatan" method="POST" action="{{ route('admin.updateCatatan', $jenis_data->uuid) }}">
                   @csrf
                   @method('PUT')
                    <div class="modal-body">

                        {{-- <div class="form-group">
                            <label class="control-label mb-10">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3"></textarea>
                        </div> --}}

                        <div class="form-group">
                            <label class="control-label mb-10">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3"></textarea>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btn-submit-edit" class="btn btn-primary"><i class="fa fa-save" id="icon-submit-edit"></i> Simpan</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
                    </div>

                </form>
            </div>
        </div>
    </div>