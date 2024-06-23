<div id="tambah" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Tambah data</h5>
            </div>
            <form action="{{ route('admin.dataKesehatanSimpan') }}" method="POST" id="form-tambah" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    {{-- <div class="form-group">
                        <label>Judul</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div> --}}

                    <div class="form-group">
                        <label>File (Excel)</label>
                        <input type="file" class="form-control" name="file" required>
                    </div>
                </div>
                <div class="modal-footer m-auto justify-content-center">
                    <button type="submit" id="btn-submit" class="btn btn-primary">
                        <i class="fa fa-save" id="icon-submit"></i> Simpan</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"> Tutup</i></button>
                </div>
            </form>
        </div>
    </div>
</div>