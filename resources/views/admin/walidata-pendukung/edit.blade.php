<div id="modal-edit-akun-walidata-pendukung" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Edit Username Akun Walidata Pendukung</h5>
            </div>
            
            <form action="" id="form-edit-akun-walidata-pendukung" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" name="username" id="username_walidata_pendukung" required>
                        <input type="hidden" class="form-control" name="user_id" id="user_id_walidata_pendukung" required>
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