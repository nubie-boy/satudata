<link href="{{ asset('landing/css/bootstrap.min.css') }}" rel="stylesheet" />
<script src="{{ asset('landing/js/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('landing/js/bootstrap.min.js') }}"></script>

<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

<div id="download-excell" class="modal fade" role="dialog" aria-labelledby="myModalLabel" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Unduh Data Excel <br>
                    <u>{{ $data->jenis_data }}</u>
                </h5>
            </div>

            <form id="form-download-excell" method="POST" action="{{ route('excel') }}">
               @csrf
                <div class="modal-body">

                    <input type="hidden" name="uuid" value="{{ $data->uuid }}">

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
                    <button type="submit" id="btn-submit-excell" class="btn btn-block" style="background-color: #4ac4f3; color: white">
                        <i class="fa fa-download"></i> Unduh
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>


<script>
    $("#download-excell").modal({backdrop: 'static', keyboard: false});
</script>