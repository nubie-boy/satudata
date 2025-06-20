<div id="modal-hapus-semua" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Hapus Semua Data</h5>
            </div>
            
            <div class="modal-body">
              <div style="text-align: center; !important; justify-content: center;">
                  <img src="{{ asset('img/help-icon.png') }}" style="width: 150px; height: 150px;">
                  <br>
                  <div style="font-weight: bold; color: black; font-size: 20px; margin-top: 15px;">
                      Semua Data Akan Dihapus, <br> Lanjutkan ?
                  </div>
              </div>
            </div>
            <div class="modal-footer">
                <div class="text-center">
                    <form action="{{ route('admin.data_statistik_hapus_semua', $jenis_data->id) }}" class="d-inline" method="POST" onsubmit="showLoader()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-primary"><i class="fa fa-check-circle"></i> Ya</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"></i> Batal</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>