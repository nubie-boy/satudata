<div id="download-infografis" class="modal fade" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    {{-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> --}}
                    <h5 class="modal-title">Unduh Infografis</h5>
                </div>

                <form action="{{ route('infografisDownload') }}" method="POST" class="d-inline">
                    @csrf
                                        
                    <div class="modal-body">

                        <input type="text" id="input_judul_infografis" name="judul" value="" hidden>
                        <input type="text" id="input_foto_infografis" name="foto" value="" hidden>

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
                        <button type="submit" id="btn-submit-infografis" class="btn btn-block" style="background-color: #4ac4f3; color: white;"><i class="fa fa-download"></i> Unduh Infografis</button>
                        {{-- <button type="submit" id="btn-submit" class="btn btn-primary"><i class="fa fa-download" id="icon-submit"></i> Download</button> --}}
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
                    </div>

                </form>
            </div>
        </div>
    </div>