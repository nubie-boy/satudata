<!-- Modal -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="exampleModalLabel">Tambah Data</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('admin.skpd.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama SKPD</label>
                        <input type="text" class="form-control" name="nama_skpd" required>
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