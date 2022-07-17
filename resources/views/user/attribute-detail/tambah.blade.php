<div id="modal-tambah-detail{{ $item->id }}" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Tambah Detail Attribute</h5>
            </div>
            
            <form id="form-tambah" action="{{ route('user.attribute_detail_simpan', $item->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Detail Attribute</label>
                        <input type="text" class="form-control" name="detail_attribute" required>
                    </div>

                    <div class="form-group">
                        <label>Tipe Data</label>
                        <select name="tipe_data" class="form-control" required>
                            <option value="" disabled>--Pilih--</option>
                            <option value="Teks">Teks</option>
                            <option value="Angka">Angka</option>
                            <option value="Desimal">Desimal</option>
                            <option value="Pilihan">Pilihan</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer m-auto justify-content-center">
                    <button type="submit" id="btn-simpan" class="btn btn-primary"><i class="fa fa-save"> Simpan</i></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"> Tutup</i></button>
                </div>
            </form>

        </div>
    </div>
</div>