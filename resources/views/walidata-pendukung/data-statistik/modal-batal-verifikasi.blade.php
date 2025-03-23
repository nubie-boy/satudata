<div id="modal-batal-verifikasi" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Batal Verifikasi Data</h5>
                </div>
                
                <form action="{{ route('walidataPendukung.batal_verifikasi') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="id" id="id_verifikasi_batal">
                    <input type="hidden" name="uuid_jenis_data" id="uuid_jenis_data_batal">

                    <div class="modal-body">
                        <div style="text-align: center; !important; justify-content: center;">
                            <div style="font-weight: bold; color: black; font-size: 20px; margin-top: 15px;">
                                Apakah anda yakin untuk membatalkan verifikasi data <br>
                                "<span id="nama_jenis_data" style="text-decoration: underline; font-weight: bold;"></span>" ?
                            </div>
                        </div>
                
                    </div>

                    <div class="modal-footer" style="text-align: center !important;">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-check-circle"></i> Ya</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"></i> Batal</button>
                    </div>
                    
                </form>

            </div>
        </div>
    </div>