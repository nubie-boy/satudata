<div id="modal-edit" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Edit Data</h5>
            </div>
            
            <form action="" id="form-edit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Bidang Urusan</label>
                        <input type="text" class="form-control" name="bidang_urusan" id="bidang_urusan" required>
                    </div>
                </div>
                <div class="modal-footer m-auto justify-content-center">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"> Simpan</i></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"> Tutup</i></button>
                </div>
            </form>

        </div>
    </div>
</div>