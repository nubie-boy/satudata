<div id="modal-reset-verifikasi" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Reset Semua Verifikasi</h5>
                </div>

                <div class="modal-body">
                    <div style="text-align: center; !important; justify-content: center;">
                        <img src="{{ asset('img/help-icon.png') }}" style="width: 150px; height: 150px;">
                        <br>
                        <div style="font-weight: bold; color: black; font-size: 20px; margin-top: 15px;">
                            Apakah anda yakin untuk Reset Verifikasi <br>
                            "<span id="name_data_reset" style="text-decoration: underline; font-weight: bold;"></span>" ?
                        </div>
                    </div>
                  </div>
                  <hr>
                  <div class="modal-footer justify-content-center">
                    <form action="{{ route('admin.reset_verifikasi') }}" method="POST" class="d-inline text-center">
                        @csrf
                        <input type="hidden" name="id" id="id_reset">
                        <input type="hidden" name="uuid" id="uuid_reset">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-check-circle"></i> Ya</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"></i> Batal</button>
                    </form>
                  </div>

            </div>
        </div>
    </div>