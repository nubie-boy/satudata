<footer class="bg-dark text-light">
        <div class="container" id="kritiksaran">
            <div class="f-items default-padding">
                <div class="row">
                    <div class="col-lg-3 col-md-6 item">
                        <div class="f-item about">
                            <img src="{{ asset('img/logo-pemko.png')}}" style="width: 80px; height: 100px;" alt="Logo">
                            <p style="font-size: 18px; line-height: 30px; margin-top: -20px;">
                                Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin
                            </p>
                            {{-- <form action="#">
                                <input type="email" placeholder="Your Email" class="form-control" name="email">
                                <button type="submit"> <i class="arrow_right"></i></button>  
                            </form> --}}
                        </div>

                        <hr style="width: 95%;">

                        <div class="f-item link" style="margin-top: 1.5vh">
                            <h4 class="widget-title">Statistik Pengunjung</h4>

                            {{-- UMAMI --}}
                            {{-- <a href="https://umami.banjarmasinkota.go.id/share/X54CV8zW5ZclCQFu/satudata.banjarmasinkota.go.id" target="_blank" style="color: white; background-color: #4ac4f3;" class="btn btn-block">Lihat Statistik Pengunjung</a> --}}

                            {{-- HISTATS --}}
                            {{-- <a href="https://www.histats.com/viewstats/?sid=4728104&ccid=408" target="_blank" style="color: white; background-color: #4ac4f3;" class="btn btn-block">Lihat Statistik Pengunjung</a> --}}

                            <div id="histats_counter"></div>
                        </div>
                    </div>
                    {{-- style="left: -20px" --}}
                    <div class="col-lg-6 col-md-6 item">
                        <div class="f-item about" style="border-right: 0px !important;">
                            <h4 class="widget-title" style="margin-bottom: -10px !important;">
                                Kritik dan Saran terkait Portal Satu Data Kota Banjarmasin
                            </h4>
                            <form action="{{ route('kritikSaranSimpan') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md">
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="nama" placeholder="Nama *" required>
                                        </div>
                                    </div>
                                        
                                    <div class="col-md">
                                        <div class="form-group">
                                            <input type="email" class="form-control" name="email" placeholder="Email *" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md">
                                        <div class="form-group">
                                            <textarea name="pesan" class="form-control" style="background: #283353; color: white; border: 1px dashed rgba(255, 255, 255, 0.1); font-size: 14px;" rows="5" placeholder="Pesan *" required></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div style="text-align: center;" class="mb-2">
                                    <div class="cf-turnstile"
                                        data-sitekey="{{ config('services.cloudflare.turnstile.site_key') }}"
                                        data-callback="onTurnstileSuccess">
                                    </div>
                                  </div>

                                {{-- <button type="submit" class="btn btn-block">Kirim</button> --}}
                                <input type="submit" class="btn btn-block" value="Kirim" style="background: #4ac4f3; color: #ffffff; font-size: 15px;">
                            </form>

                            <br>  
                            <hr>

                        </div>

                        <table  class="tabel-span" border="0" style="margin-top: 2vh">
                            <tr>
                                <td width="60%">
                                    <h5 class="widget-title">
                                        Apabila ada kritik dan saran terkait Pemerintah Kota Banjarmasin, bisa menuju
                                        <a href="https://lapor.go.id/" target="_blank" style="color: #4ac4f3; font-style: italic;">Aplikasi E-Lapor</a>
                                    </h5>
                                </td>
                                <td align="right">
                                    <a href="https://lapor.go.id/" target="_blank">
                                        <img src="{{ asset('img/lapor.png') }}" style="width: 60%; height: 60%" alt="">
                                    </a>
                                </td>
                            </tr>
                        </table>

                        {{-- <h4 class="widget-title" style="margin-top: 2vh; margin-bottom: 0vh">
                            Apabila ada kritik dan saran terkait Pemerintah Kota Banjarmasin, bisa menuju :
                        </h4>
                        <a href="https://lapor.go.id/" target="_blank">
                            <center>
                                <img src="{{ asset('img/lapor.png') }}" style="width: 30%; height: 30%" alt="">
                            </center>
                        </a> --}}
                    </div>

                    <div class="col-lg-3 col-md-6 item">
                        <div class="f-item contact-widget">
                            <h4 class="widget-title">Info Kontak</h4>
                            <div class="address">
                                <ul>
                                    <li>
                                        <div class="icon">
                                            <i class="fas fa-home"></i>
                                        </div>
                                        <div class="content">
                                            <strong>Alamat:</strong>
                                            Jl. RE Martadinata No.1, Kertak Baru Ilir, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan Kode Pos 70231
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <div class="content">
                                            <strong>Email:</strong>
                                            <a href="#">diskominfotik@mail.banjarmasinkota.go.id</a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <div class="content">
                                            <strong>Telepon:</strong>
                                            <a href="tel:2151234567">-</a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="icon">
                                            <i class="fas fa-instagram"></i>
                                            {{-- <img src="{{ asset('img/instagram.png') }}" width="20px" height="20px" alt=""> --}}
                                        </div>
                                        <div class="content">
                                            <strong>Instagram:</strong>
                                            <a href="https://www.instagram.com/diskominfotikbanjarmasin" target="_blank">diskominfotikbanjarmasin</a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Start Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10">
                        <p style="line-height: 1.2; color: #adb5bd">
                            &copy; Copyright 2021 | Di kembangkan oleh Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin
                        </p>
                    </div>
                    <div class="col-lg-2">
                        <p style="color: #283353 !important; opacity: 0 !important;">
                            &copy; Copyright 2021. All Rights Reserved by <a href="#">validthemes</a>
                        </p>
                    </div>
                    {{-- <div class="col-lg-4 text-right link">
                        <ul>
                            <li style="line-height: 1.2; color: #adb5bd">
                                Di kembangkan oleh Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin
                            </li>
                            <li>
                                <a href="#">Terms</a>
                            </li>
                            <li>
                                <a href="#">Privacy</a>
                            </li>
                            <li>
                                <a href="#">Support</a>
                            </li>
                        </ul>
                    </div> --}}
                </div>
            </div>
        </div>
        <!-- End Footer Bottom -->
    </footer>

   <!-- Histats.com  START  (aync)-->
   <script type="text/javascript">var _Hasync= _Hasync|| [];
    _Hasync.push(['Histats.start', '1,4728104,4,408,270,55,00011111']);
    _Hasync.push(['Histats.fasi', '1']);
    _Hasync.push(['Histats.track_hits', '']);
    (function() {
    var hs = document.createElement('script'); hs.type = 'text/javascript'; hs.async = true;
    hs.src = ('//s10.histats.com/js15_as.js');
    (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(hs);
    })();
    </script>
    <noscript>
        <a href="/" target="_blank"><img  src="//sstatic1.histats.com/0.gif?4728104&101" alt="free counter with statistics" border="0">
        </a>
    </noscript>
    <!-- Histats.com  END  -->