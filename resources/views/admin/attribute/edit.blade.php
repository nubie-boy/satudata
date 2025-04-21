<div id="modal-edit" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Edit Data Variabel</h5>
            </div>
            
            <form action="" id="form-edit" method="POST">
                @csrf
                @method('PUT')

                
                <input type="hidden" class="form-control" name="jenis_data_id" id="jenis_data_id" required>

                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Variabel</label>
                        <input type="text" class="form-control" name="nama_attribute" id="nama_attribute" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Tipe Data</label>
                        <select name="tipe_data" id="tipe_data" class="form-control" required>
                            <option value="text">Teks</option>
                            <option value="number">Angka</option>
                            <option value="pilihan">Sub Variabel</option>
                            <option value="skpd">Teks - Unit Kerja</option>
                            <option value="kecamatan">Teks - Kecamatan</option>
                            <option value="kelurahan">Teks - Kelurahan</option>
                        </select>
                    </div>

                    {{-- <div class="form-group">
                        <label>Rowspan</label>
                        <input type="number" class="form-control" name="rowspan" id="rowspan">
                    </div>

                    <div class="form-group">
                        <label>Colspan</label>
                        <input type="number" class="form-control" name="colspan" id="colspan">
                    </div> --}}
                </div>

                <div class="modal-footer m-auto justify-content-center">
                    <button type="submit" class="btn btn-primary" id="btn-update"><i class="fa fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"></i> Tutup</button>
                </div>
            </form>

        </div>
    </div>
</div>