<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<title>Satu Data | Banjarmasin</title>
	<meta name="description" content="Admintres is a Dashboard & Admin Site Responsive Template by hencework." />
	<meta name="keywords" content="admin, admin dashboard, admin template, cms, crm, Admintres Admin, Admintresadmin, premium admin templates, responsive admin, sass, panel, software, ui, visualization, web app, application" />
	<meta name="author" content="hencework"/>
	
	<!-- Favicon -->
	<link rel="shortcut icon" href="favicon.ico">
	<link rel="icon"  href="{{ asset('img/logo-pemko.png') }}" type="image/x-icon">
	
	<!-- Data table CSS -->
	<link href="{{ asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>
	
	<!-- Toast CSS -->
	{{-- <link href="{{ asset('vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.css')}}" rel="stylesheet" type="text/css"> --}}

	<!-- select2 CSS -->
	<link href="{{ asset('vendors/bower_components/select2/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>
	
	<!-- bootstrap-select CSS -->
	<link href="{{ asset('vendors/bower_components/bootstrap-select/dist/css/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>
	
	<!-- vector map CSS -->
	<link href="{{ asset('vendors/vectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet" type="text/css"/>

	<!-- Data table CSS -->
	<link href="{{ asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>
	
	<!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/>

	<!-- Bootstrap Dropify CSS -->
	{{-- <link href="{{ asset('vendors/bower_components/dropify/dist/css/dropify.min.css') }}" rel="stylesheet" type="text/css"/> --}}
	
	<!-- Custom CSS -->
	<link href="{{ asset('assets/dist/css/style.css')}}" rel="stylesheet" type="text/css">

	@toastr_css

	@stack('css')
</head>

<body>
	<!-- Preloader -->
	<div class="preloader-it">
		<div class="la-anim-1"></div>
	</div>
	<!-- /Preloader -->
    <div class="wrapper theme-2-active navbar-top-light horizontal-nav">
		<!-- Top Menu Items -->
			<nav class="navbar navbar-inverse navbar-fixed-top">
				<div class="nav-wrap">
				<div class="mobile-only-brand pull-left">
					<div class="nav-header pull-left">
						<div class="logo-wrap">
							<a href="#">
								{{-- <img class="brand-img" src="{{ asset('img/logo-pemko.png')}}" height="55" alt="brand"/> --}}
								<span class="brand-text"><img src="{{ asset('img/satu data biru.png')}}" style="width: 230px" alt="brand"/></span>
							</a>
							{{-- <label style="margin-top: -50px; font-size: 15px; font-weight: bold;">Satu Data</label> --}}
						</div>
					</div>	
					<a id="toggle_nav_btn" class="toggle-left-nav-btn inline-block ml-20 pull-left" href="javascript:void(0);"><i class="ti-align-left"></i></a>
				
					<a id="toggle_mobile_nav" class="mobile-only-view" href="javascript:void(0);"><i class="ti-more"></i></a>
					
				</div>
				<div id="mobile_only_nav" class="mobile-only-nav pull-right">
					<ul class="nav navbar-right top-nav pull-right">
						

						{{-- <li class="dropdown alert-drp">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="ti-bell top-nav-icon"></i><span class="top-nav-icon-badge">5</span></a>
							<ul  class="dropdown-menu alert-dropdown" data-dropdown-in="bounceIn" data-dropdown-out="bounceOut">
								<li>
									<div class="notification-box-head-wrap">
										<span class="notification-box-head pull-left inline-block">notifications</span>
										<a class="txt-danger pull-right clear-notifications inline-block" href="javascript:void(0)"> clear all </a>
										<div class="clearfix"></div>
										<hr class="light-grey-hr ma-0"/>
									</div>
								</li>
								<li>
									<div class="streamline message-nicescroll-bar">
										<div class="sl-item">
											<a href="javascript:void(0)">
												<div class="icon bg-green">
													<i class="ti-briefcase "></i>
												</div>
												<div class="sl-content">
													<span class="inline-block capitalize-font  pull-left truncate head-notifications">
													New subscription created</span>
													<span class="inline-block font-11  pull-right notifications-time">2pm</span>
													<div class="clearfix"></div>
													<p class="truncate">Your customer subscribed for the basic plan. The customer will pay $25 per month.</p>
												</div>
											</a>	
										</div>
										<hr class="light-grey-hr ma-0"/>
										<div class="sl-item">
											<a href="javascript:void(0)">
												<div class="icon bg-yellow">
													<i class="zmdi zmdi-trending-down"></i>
												</div>
												<div class="sl-content">
													<span class="inline-block capitalize-font  pull-left truncate head-notifications txt-warning">Server #2 not responding</span>
													<span class="inline-block font-11 pull-right notifications-time">1pm</span>
													<div class="clearfix"></div>
													<p class="truncate">Some technical error occurred needs to be resolved.</p>
												</div>
											</a>	
										</div>
										<hr class="light-grey-hr ma-0"/>
										<div class="sl-item">
											<a href="javascript:void(0)">
												<div class="icon bg-blue">
													<i class="zmdi zmdi-email"></i>
												</div>
												<div class="sl-content">
													<span class="inline-block capitalize-font  pull-left truncate head-notifications">2 new messages</span>
													<span class="inline-block font-11  pull-right notifications-time">4pm</span>
													<div class="clearfix"></div>
													<p class="truncate"> The last payment for your G Suite Basic subscription failed.</p>
												</div>
											</a>	
										</div>
										<hr class="light-grey-hr ma-0"/>
										<div class="sl-item">
											<a href="javascript:void(0)">
												<div class="sl-avatar">
													<img class="img-responsive" src="{{ asset('img/person-icon.png') }}" alt="avatar"/>
												</div>
												<div class="sl-content">
													<span class="inline-block capitalize-font  pull-left truncate head-notifications">Sandy Doe</span>
													<span class="inline-block font-11  pull-right notifications-time">1pm</span>
													<div class="clearfix"></div>
													<p class="truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
												</div>
											</a>	
										</div>
										<hr class="light-grey-hr ma-0"/>
										<div class="sl-item">
											<a href="javascript:void(0)">
												<div class="icon bg-red">
													<i class="zmdi zmdi-storage"></i>
												</div>
												<div class="sl-content">
													<span class="inline-block capitalize-font  pull-left truncate head-notifications txt-danger">99% server space occupied.</span>
													<span class="inline-block font-11  pull-right notifications-time">1pm</span>
													<div class="clearfix"></div>
													<p class="truncate">consectetur, adipisci velit.</p>
												</div>
											</a>	
										</div>
									</div>
								</li>
								<li>
									<div class="notification-box-bottom-wrap">
										<hr class="light-grey-hr ma-0"/>
										<a class="block text-center read-all" href="javascript:void(0)"> read all </a>
										<div class="clearfix"></div>
									</div>
								</li>
							</ul>
						</li> --}}

						<li class="dropdown auth-drp">
							<a href="#" class="dropdown-toggle pr-0" data-toggle="dropdown"><img src="{{ asset('img/man-icon.png') }}" alt="user_auth" class="user-auth-img img-circle"/><span class="user-online-status"></span></a>
							<ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
								<li>
									@if (Auth::user()->role_id == 1)
										<a href="{{ route('admin.profile.index') }}"><i class="zmdi zmdi-account"></i><span>Profil</span></a>
									@else
										<a href="{{ route('user.profile.index') }}"><i class="zmdi zmdi-account"></i><span>Profil</span></a>
									@endif
								</li>
								<li class="divider"></li>
								<li class="sub-menu show-on-hover">
									<a href="#" class="dropdown-toggle pr-0 level-2-drp"><i class="zmdi zmdi-check text-success"></i> available</a>
									<ul class="dropdown-menu open-left-side">
										<li>
											<a href="#"><i class="zmdi zmdi-check text-success"></i><span>available</span></a>
										</li>
										<li>
											<a href="#"><i class="zmdi zmdi-circle-o text-warning"></i><span>busy</span></a>
										</li>
										<li>
											<a href="#"><i class="zmdi zmdi-minus-circle-outline text-danger"></i><span>offline</span></a>
										</li>
									</ul>	
								</li>
								<li class="divider"></li>
								<li>
									<a href="{{ route('logout') }}"><i class="zmdi zmdi-power"></i><span>Log Out</span></a>
								</li>
							</ul>
						</li>
					</ul>
				</div>	
				</div>
			</nav>
			<!-- /Top Menu Items -->
			
			<!-- Left Sidebar Menu -->
			<div class="fixed-sidebar-left">
				<ul class="nav navbar-nav side-nav nicescroll-bar">
					<li class="navigation-header">
						<span>Main</span> 
						<hr/>
					</li>
					
					@if (Auth::user()->role_id == 1)
						<li>
							<a href="{{ route('admin.adminIndex') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Dashboard</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.skpd.index') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">SKPD</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.bidangUrusanIndex') }}"><div class="pull-left"><i class="ti-list mr-10"></i><span class="right-nav-text">Bidang Urusan</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.EwalidataIndex') }}"><div class="pull-left"><i class="ti-layout-list-thumb-alt mr-10"></i><span class="right-nav-text">E-Walidata</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.jenis_data') }}"><div class="pull-left"><i class="ti-bar-chart mr-10"></i><span class="right-nav-text">Data Statistik</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.publikasiIndex') }}"><div class="pull-left"><i class="ti-pencil-alt mr-10"></i><span class="right-nav-text">Publikasi</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.infografisIndex') }}"><div class="pull-left"><i class="ti-image mr-10"></i><span class="right-nav-text">Infografis</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.rumahSewaIndex') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Rumah Sewa</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.profile.index') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">Profil</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('admin.LogFileDownloadIndex') }}"><div class="pull-left"><i class="ti-layout-list-post mr-10"></i><span class="right-nav-text">Log File Download</span></div><div class="clearfix"></div></a>
						</li>
					
					@else
						<li>
							<a href="{{ route('user.index') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Dashboard</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('user.profile.index') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">Profil</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('user.jenis_data') }}"><div class="pull-left"><i class="ti-bar-chart mr-10"></i><span class="right-nav-text">Data Statistik</span></div><div class="clearfix"></div></a>
						</li>
					@endif
					
					{{-- <li>
						<a href="javascript:void(0);" data-toggle="collapse" data-target="#app_dr"><div class="pull-left"><i class="ti-bar-chart mr-10"></i><span class="right-nav-text">Data Statistik </span></div><div class="pull-right"><i class="ti-angle-down"></i></div><div class="clearfix"></div></a>
						<ul id="app_dr" class="collapse collapse-level-1 two-col-list">
							
							<li>
								<a href="javascript:void(0);" data-toggle="collapse" data-target="#dprd">DPRD<div class="pull-right"><i class="ti-angle-down "></i></div><div class="clearfix"></div></a>
								<ul id="dprd" class="collapse collapse-level-2 two-col-list dr-change-pos">
									<li>
										<a href="{{ route('admin.dprd.jml_anggota_pp_jk') }}">Jumlah Anggota DPRD Menurut Asal Partai Politik dan Jenis Kelamin di Kota Banjarmasin</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_anggota_umur_jk') }}">Jumlah Anggota DPRD Menurut Kelompok Umur dan Jenis Kelamin di Kota Banjarmasin</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_anggota_fraksi') }}">Jumlah Anggota DPRD Berdasarkan Fraksi</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_anggota_pendidikan') }}">Jumlah Anggota DPRD Menurut Pendidikan dan Jenis Kelamin di Kota Banjarmasin</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_anggota_komisi') }}">Jumlah Anggota DPRD Berdasarkan Komisi</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_rapat_paripurna') }}">Jumlah Rapat Paripurna DPRD</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_keputusan_inisiatif') }}">Jumlah Keputusan Insiatif yang Dihasilkan DPRD</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_kegiatan') }}">Jumlah Kegiatan DPRD Menurut Jenisnya</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_keputusan') }}">Jumlah Keputusan yang Dihasilkan Oleh DPRD Menurut Jenisnya</a>
									</li>
									<li>
										<a href="{{ route('admin.dprd.jml_produk_hukum') }}">Jumlah Produk Hukum Daerah</a>
									</li>
									<li>
										<a href="#"></a>
									</li>
								</ul>
							</li>

						</ul>
					</li> --}}
				</ul>
			</div>
			<!-- /Left Sidebar Menu -->
				
			
		
        <!-- Main Content -->
		<div class="page-wrapper">
			@yield('content')
			<!-- /Main Content -->
			
			<!-- Footer -->
			<footer class="footer pl-30 pr-30">
				<div class="container">
					<div class="row">
						<div class="col-sm-6">
							<p>2018 &copy; Admintres. Pampered by Hencework</p>
						</div>
						<div class="col-sm-6 text-right">
							<p>Follow Us</p>
							<a href="#"><i class="fa fa-facebook"></i></a>
							<a href="#"><i class="fa fa-twitter"></i></a>
							<a href="#"><i class="fa fa-google-plus"></i></a>
						</div>
					</div>
				</div>
			</footer>
			<!-- /Footer -->
			
		</div>

    </div>
    <!-- /#wrapper -->
	
	<!-- JavaScript -->
	
    <!-- jQuery -->
    <script src="{{ asset('vendors/bower_components/jquery/dist/jquery.min.js') }}"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="{{ asset('vendors/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.min.js') }}"></script>
    
	<!-- Data table JavaScript -->
	<script src="{{ asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js') }}"></script>
	
	<!-- Slimscroll JavaScript -->
	<script src="{{ asset('assets/dist/js/jquery.slimscroll.js') }}"></script>
	
	<!-- Progressbar Animation JavaScript -->
	<script src="{{ asset('vendors/bower_components/waypoints/lib/jquery.waypoints.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/jquery.counterup/jquery.counterup.min.js') }}"></script>
	
		<!-- ChartJS JavaScript -->
	<script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
	{{-- <script src="{{ asset('assets/dist/js/chartjs-data.js')}}"></script> --}}

	<!-- Fancy Dropdown JS -->
	<script src="{{ asset('assets/dist/js/dropdown-bootstrap-extended.js') }}"></script>
	
	<!-- Sparkline JavaScript -->
	<script src="{{ asset('vendors/jquery.sparkline/dist/jquery.sparkline.min.js') }}"></script>
	
	<!-- Owl JavaScript -->
	<script src="{{ asset('vendors/bower_components/owl.carousel/dist/owl.carousel.min.js') }}"></script>
	
	<!-- Switchery JavaScript -->
	<script src="{{ asset('vendors/bower_components/switchery/dist/switchery.min.js') }}"></script>

	<!-- Select2 JavaScript -->
	<script src="{{ asset('vendors/bower_components/select2/dist/js/select2.full.min.js')}}"></script>

	<!-- Bootstrap Select JavaScript -->
	<script src="{{ asset('vendors/bower_components/bootstrap-select/dist/js/bootstrap-select.min.js')}}"></script>

	<!-- Data table JavaScript -->
	<script src="{{ asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js')}}"></script>
	<script src="{{ asset('assets/dist/js/dataTables-data.js')}}"></script>

	<script src="{{ asset('vendors/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/datatables.net-buttons/js/buttons.flash.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/jszip/dist/jszip.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/pdfmake/build/pdfmake.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/pdfmake/build/vfs_fonts.js') }}"></script>
	
	<script src="{{ asset('vendors/bower_components/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
	<script src="{{ asset('vendors/bower_components/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
	<script src="{{ asset('assets/dist/js/export-table-data.js')}}"></script>
	
	<!-- Vector Maps JavaScript -->
    <script src="{{ asset('vendors/vectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
	<script src="{{ asset('vendors/vectormap/jquery-jvectormap-us-aea-en.js') }}"></script>
    <script src="{{ asset('vendors/vectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
	<script src="{{ asset('assets/dist/js/vectormap-data.js') }}"></script>
	
	<!-- Toast JavaScript -->
	{{-- <script src="{{ asset('vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.js') }}"></script> --}}
	
	<!-- Piety JavaScript -->
	<script src="{{ asset('vendors/bower_components/peity/jquery.peity.min.js') }}"></script>
	<script src="{{ asset('assets/dist/js/peity-data.js') }}"></script>
	
	<!-- Chartist JavaScript -->
	<script src="{{ asset('vendors/bower_components/chartist/dist/chartist.min.js') }}"></script>
	
	<!-- Morris Charts JavaScript -->
    {{-- <script src="{{ asset('vendors/bower_components/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('vendors/bower_components/morris.js/morris.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.js') }}"></script> --}}
	
	<!-- Init JavaScript -->
	<script src="{{ asset('assets/dist/js/init.js') }}"></script>

	@toastr_js
	@toastr_render

	<script>
		$(function () {
            $('.select2').select2({
                allowClear: true,
            });
        });
		// MODAL DELETE
            $(".tombol-hapus").click(function() {
                let route = $(this).data("route");
                let name = $(this).data("name");
                $('#form-konfirmasi-hapus').attr("action", route);
                $('#nama-hapus').empty();
                $('#nama-hapus').append(name);
                $('#modal-hapus').modal('show');
            });
	</script>

	@stack('script')
</body>

</html>
