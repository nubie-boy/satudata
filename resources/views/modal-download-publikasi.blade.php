<div id="download-publikasi" class="modal fade" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Unduh Publikasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>

                <form method="POST" action="{{ route('publikasiDownload') }}" id="download-publikasi">
                    @csrf
                                        
                    <div class="modal-body">

                        <input type="text" class="form-control" id="input_judul_publikasi" name="judul" value="" hidden>
                        <input type="text" class="form-control" id="input_file_publikasi" name="file" value="" hidden>

                        <div class="form-group">
                            <label class="control-label mb-10">Email</label>
                            <input type="email" class="form-control" name="email" required>
                            <div style="line-height: 120% !important; margin-top: 5px; font-size: 14px; font-family: 'Times New Roman', Times, serif;">Kami akan menghubungi alamat email anda apabila terdapat informasi update mengenai data statistik yang anda unduh</div>
                        </div>

                        <div class="cf-turnstile"
                            data-sitekey="{{ config('services.cloudflare.turnstile.site_key') }}"
                            data-callback="onTurnstileSuccess">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btn-submit-publikasi" class="btn btn-block" style="background-color: #4ac4f3; color: white;"><i class="fa fa-download"></i> Unduh Publikasi</button>
                    </div>

                </form>
            </div>
        </div>
    </div>