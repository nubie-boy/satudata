<div id="modal-verifikasi" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Verifikasi Data</h5>
                </div>
                
                <form action="{{ route('walidataPendukung.verifikasi') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="id" id="id_verifikasi">

                    <div class="modal-body">
                    
                        @foreach ($formPertanyaan as $key => $item)
                            
                            <div class="form-group">
                                <label>
                                    <ol start="{{ $key + 1 }}" style="margin: 0px 14px;">
                                        <li>
                                            <b class="tebal">{{ $item->judul }}</b> <br>
                                            @if ($item->url)
                                                {{ $item->tanya }} <a href="{{ $item->url }}" target="_blank" style="color: #0000EE;">{{ $item->url }}</a>
                                            @else    
                                                {{ $item->tanya }}
                                            @endif
                                        </li>
                                    </ol>
                                </label>
                                <input type="hidden" class="form-control" name="judul_pertanyaan_{{ $key+1 }}" value="{{ $item->judul }}">
                                <input type="hidden" class="form-control" name="pertanyaan_{{ $key+1 }}" value="{{ $item->pertanyaan }}">
                                {{-- <input type="text" class="form-control" name="jawaban_{{ $key+1 }}" required placeholder="Jawaban"> --}}

                                <select name="jawaban_{{ $key+1 }}" class="form-control" required>
                                    <option value="" disabled selected>--Pilih Jawaban--</option>
                                    <option value="Ya">Ya</option>
                                    <option value="Tidak">Tidak</option>
                                </select>
                            </div>
                        
                        @endforeach

                        

                        <div class="form-group">
                            <label style="font-weight: bold; color: black;">Status Verifikasi</label>
                            <select name="status_verifikasi" id="status_verifikasi" class="form-control" required>
                                <option value="" disabled selected>--Pilih--</option>
                                <option value="Sudah Verifikasi">Verifikasi</option>
                                <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label style="font-weight: bold; color: black;">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="5" class="form-control" placeholder="Silahkan isi jika Perlu Perbaikan"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer" style="text-align: center !important;">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-check-circle"></i> Verifikasi</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times-circle"></i> Batal</button>
                    </div>
                    
                </form>

            </div>
        </div>
    </div>