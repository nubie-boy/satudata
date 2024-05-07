<div id="download-excell" class="modal fade" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    {{-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> --}}
                    <h5 class="modal-title">Download File Excel</h5>
                </div>

                <form id="form-download-excell" method="POST" action="{{ route('excel') }}">
                   @csrf
                    <div class="modal-body">

                        <input type="hidden" name="uuid" value="{{ $jenis_data->uuid }}">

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
                        <button type="submit" id="btn-submit-excell" class="btn btn-primary"><i class="fa fa-download"></i> Download</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
                    </div>

                </form>
            </div>
        </div>
    </div>