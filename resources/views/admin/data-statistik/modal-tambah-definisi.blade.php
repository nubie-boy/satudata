<div id="tambah-definisi" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Tambah Definisi Operasional</h5>
                </div>
                <form id="form-tambah-definisi" method="POST" action="">
                   @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="control-label mb-10">Variabel</label>
                            <input type="text" class="form-control" name="variabel" required>
                        </div>

                        <div class="form-group">
                            <label class="control-label mb-10">Definisi Operasional</label>
                            <textarea class="form-control" name="definisi_operasional" rows="3" required></textarea>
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