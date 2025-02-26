<div id="modal-tambah" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Tambah Data</h5>
            </div>
            
            <form action="{{ route('admin.bidangUrusanSimpan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tema</label>
                        <input type="text" class="form-control" name="bidang_urusan" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Icon</label>
                        <input type="file" class="form-control" name="icon" required>
                    </div>
                </div>

                <div class="modal-footer m-auto justify-content-center">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"></i> Tutup</button>
                </div>
            </form>

        </div>
    </div>
</div>