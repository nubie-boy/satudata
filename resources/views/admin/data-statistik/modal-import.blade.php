<div id="modal-import" class="modal fade" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Import Excel</h5>
                </div>
                <form method="POST" action="{{ route('admin.dataStatistikImport') }}" enctype="multipart/form-data">
                   @csrf
                    <div class="modal-body">

                        <input type="hidden" name="jenis_data_id" value="{{ $jenis_data->id }}">

                        <div class="form-group">
                            <label class="control-label mb-10">File</label>
                            <div class="fileinput input-group fileinput-new" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput">
                                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                    <span class="fileinput-filename"></span>
                                </div>
                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                    <i class="fa fa-upload"></i>
                                    <span class="fileinput-new btn-text">Ambil File</span> 
                                    <span class="fileinput-exists btn-text">Ubah</span>
                                    
                                    {{-- <input type="hidden" value="" name="..."> --}}
                                    <input type="file" name="file">
                                </span>
                                <a href="#" class="input-group-addon btn btn-default btn-anim fileinput-exists" data-dismiss="fileinput">
                                    <i class="fa fa-trash"></i>
                                    <span class="btn-text"> Hapus</span>
                                </a> 
                            </div>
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