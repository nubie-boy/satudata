<div id="modal-hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Hapus Data</h5>
            </div>
            
            <div class="modal-body">
              <div style="text-align: center; !important; justify-content: center;">
                  <img src="{{ asset('img/help-icon.png') }}" style="width: 150px; height: 150px;">
                  <br>
                  <div style="font-weight: bold; color: black; font-size: 20px; margin-top: 15px;">
                      "<span id="nama-hapus" style="font-weight: bold;"></span>" Akan Dihapus, <br> Lanjutkan ?
                  </div>
              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <form action="" method="POST" class="d-inline text-center" id="form-konfirmasi-hapus">
                  @csrf
                  @method('delete')
                  <button type="submit" class="btn btn-primary"><i class="fa fa-check-circle"> Ya</i></button>
                  <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"> Batal</i></button>
              </form>
            </div>

        </div>
    </div>
</div>