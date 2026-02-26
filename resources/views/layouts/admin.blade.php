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
	{{-- <link rel="shortcut icon" href="favicon.ico"> --}}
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

	<!-- Fancy-Buttons CSS -->
	<link href="{{ asset('assets/dist/css/fancy-buttons.css') }}" rel="stylesheet" type="text/css">

	<!-- Fontawesome v6 -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<!-- Bootstrap Dropify CSS -->
	{{-- <link href="{{ asset('vendors/bower_components/dropify/dist/css/dropify.min.css') }}" rel="stylesheet" type="text/css"/> --}}
	
	<!-- Custom CSS -->
	<link href="{{ asset('assets/dist/css/style.css')}}" rel="stylesheet" type="text/css">

	{{-- @if (Auth::user()->role_id == 1)
		<style>
			@media (min-width: 1025px) {
				.horizontal-nav .fixed-sidebar-left>.slimScrollDiv {
					max-width: 1480px !important;
				}
			}
		</style>
	@endif --}}

	@toastr_css

	<style>
		#loader-overlay {
			position: fixed;
			top: 0;
			left: 0;
			height: 100vh;
			width: 100vw;
			background: rgba(255, 255, 255, 0.8);
			z-index: 9999;
			display: flex;
			justify-content: center;
			align-items: center;
			pointer-events: all;
		}

		.spinner {
			width: 50px;
			height: 50px;
			border: 6px solid #f3f3f3;
			border-top: 6px solid #3498db;
			border-radius: 50%;
			animation: spin 1s linear infinite;
		}

		@keyframes spin {
			0%   { transform: rotate(0deg); }
			100% { transform: rotate(360deg); }
		}
	</style>

	@stack('css')
</head>

<body>
	<!-- Loader Overlay -->
	<div id="loader-overlay" style="display: none;">
		<div class="spinner"></div>
	</div>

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
						

						{{-- HITUNG JUMLAH NOTIF --}}
						@php
							$count_notif = DB::table('notifikasi')->where('user_id', Auth::user()->id)->where('status_baca', 0)->count();
							$query_notif = DB::table('notifikasi')->where('user_id', Auth::user()->id)->take(10)->orderBy('id', 'DESC')->get();
						@endphp

						<li class="dropdown alert-drp">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="ti-bell top-nav-icon"></i>
								@if ($count_notif > 0)
									<span class="top-nav-icon-badge">{{ $count_notif }}</span>
								@endif
							</a>
							<ul  class="dropdown-menu alert-dropdown" data-dropdown-in="bounceIn" data-dropdown-out="bounceOut">
								<li>
									<div class="notification-box-head-wrap">
										<span class="notification-box-head pull-left inline-block">Notifikasi</span>
										{{-- <a class="txt-danger pull-right clear-notifications inline-block" href="javascript:void(0)"> clear all </a> --}}
										<div class="clearfix"></div>
										<hr class="light-grey-hr ma-0"/>
									</div>
								</li>
								<li>
									<div class="streamline message-nicescroll-bar">

										@foreach ($query_notif as $val)

											{{-- AMBIL NAMA JENIS DATA DAN NAMA SKPD --}}
											@php
												$head_nama_skpd = DB::table('jenis_data')->leftjoin('skpd', 'skpd.id', '=', 'jenis_data.skpd_id')->select('skpd.nama_skpd')->where('jenis_data.uuid', $val->uuid_jenis_data)->first();
											@endphp
											{{-- AMBIL NAMA JENIS DATA --}}
											
											<div class="sl-item" @if ($val->status_baca == 0) style="background-color: #abf2a2;" @endif>

												@if (Auth::user()->role_id == 1)
													@if ($val->jenis_data == "Renduk")
														<a href="{{ route('admin.rendukDetail', $val->uuid_jenis_data) }}">
													@else
														<a href="{{ route('admin.data_statistik', $val->uuid_jenis_data) }}">
													@endif
												@elseif	(Auth::user()->role_id == 2)
													@if ($val->jenis_data == "Renduk")
														<a href="{{ route('user.rendukIndex') }}">
													@else
														<a href="{{ route('user.data_statistik', $val->uuid_jenis_data) }}">
													@endif
												@elseif	(Auth::user()->role_id == 3)
													@if ($val->jenis_data == "Renduk")
														<a href="{{ route('walidataPendukung.rendukIndex') }}">
													@else
														<a href="{{ route('walidataPendukung.data_statistik', $val->uuid_jenis_data) }}">
													@endif
												@elseif	(Auth::user()->role_id == 4)
													@if ($val->jenis_data == "Renduk")
														<a href="{{ route('bps.rendukIndex') }}">
													@else
														<a href="{{ route('bps.data_statistik', $val->uuid_jenis_data) }}">
													@endif
												@endif

													<div class="sl-content" style="margin-left: 0px !important;">
														<span class="inline-block font-12 truncate capitalize-font pull-left head-notifications">
															{{ $val->keterangan }} <br>
															<span class="text-muted">
																{{ $val->jenis_data }} 
																@if (Auth::user()->role_id != 2 && Auth::user()->role_id != 3)
																	
																	@if ($head_nama_skpd)
																		<br>
																		{{ $head_nama_skpd->nama_skpd }}
																	@endif
																@endif
															</span>
														</span>
														<span class="inline-block font-11 pull-right notifications-time">
															{{ $val->dari }} <br>
															<i class="fa fa-clock-o"></i>
															{{ \carbon\carbon::parse($val->created_at)->format('d-m-Y') }} |
															{{ \carbon\carbon::parse($val->created_at)->format('H:i') }}
														</span>
														{{-- <span class="truncate font-11">
															{{ $val->jenis_data }} 
															@if (Auth::user()->role_id != 2 && Auth::user()->role_id != 3)
																<br>
																{{ $head_jenis_data->nama_skpd }}
															@endif
														</span> --}}
														<div class="clearfix"></div>
													</div>
												</a>	
											</div>

										@endforeach

										<hr class="light-grey-hr ma-0"/>
										
									</div>
								</li>
								<li>
									<div class="notification-box-bottom-wrap">
										<hr class="light-grey-hr ma-0"/>
											@if (Auth::user()->role_id == 1)
												<a class="block text-center read-all" href="{{ route('admin.indexNotif') }}"> Lihat Semua </a>
											@elseif	(Auth::user()->role_id == 2)
												<a class="block text-center read-all" href="{{ route('user.indexNotif') }}"> Lihat Semua </a>
											@elseif	(Auth::user()->role_id == 3)
												<a class="block text-center read-all" href="{{ route('walidataPendukung.indexNotif') }}"> Lihat Semua </a>
											@elseif	(Auth::user()->role_id == 4)
												<a class="block text-center read-all" href="{{ route('bps.indexNotif') }}"> Lihat Semua </a>
											@endif
										<div class="clearfix"></div>
									</div>
								</li>
							</ul>
						</li>

						<li class="dropdown auth-drp">
							<a href="#" class="dropdown-toggle pr-0" data-toggle="dropdown">
								<img src="{{ asset('img/man-icon.png') }}" alt="user_auth" class="user-auth-img img-circle"/>
								<span class="user-online-status"></span>
							</a>
							<ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
								<li>
									@if (Auth::user()->role_id == 1)
										<a href="{{ route('admin.profile.index') }}"><i class="zmdi zmdi-account"></i><span>Profil</span></a>
									@elseif (Auth::user()->role_id == 2)
										<a href="{{ route('user.profile.index') }}"><i class="zmdi zmdi-account"></i><span>Profil</span></a>
									@elseif (Auth::user()->role_id == 3)
										<a href="{{ route('walidataPendukung.profile.index') }}"><i class="zmdi zmdi-account"></i><span>Profil</span></a>
									@elseif (Auth::user()->role_id == 4)
										<a href="{{ route('bps.profile.index') }}"><i class="zmdi zmdi-account"></i><span>Profil</span></a>
									@endif
								</li>
								<li class="divider"></li>
								<li class="sub-menu show-on-hover">
									<a href="javascript:void(0)" class="dropdown-toggle pr-0 level-2-drp"><i class="zmdi zmdi-check text-success"></i> 
										@if (Auth::user()->role->role == "Admin")
											Walidata
										@else
											{{ Auth::user()->role->role }}
										@endif
									</a>
										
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
					

					{{-- SUPERADMIN (WALIDATA) --}}
					@if (Auth::user()->role_id == 1)
						<li>
							<a href="{{ route('admin.adminIndex') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Dashboard</span></div><div class="clearfix"></div></a>
						</li>

						{{-- DATA MASTER --}}
						<li>
							<a href="javascript:void(0);" data-toggle="collapse" data-target="#data-master">
								<div class="pull-left">
									<i class="ti-server mr-10"></i>
									<span class="right-nav-text">Data Master</span>
								</div>
								<div class="pull-right"><i class="ti-angle-down"></i></div>
								<div class="clearfix"></div>
							</a>
							<ul id="data-master" class="collapse collapse-level-1">
								<li>
									<a href="{{ route('admin.bidangUrusanIndex') }}"><div class="pull-left"><i class="ti-list mr-10"></i><span class="right-nav-text">Tema</span></div><div class="clearfix"></div></a>
								</li>

								<li>
									<a href="{{ route('admin.skpd.index') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">SKPD</span></div><div class="clearfix"></div></a>
								</li>

								<li>
									<a href="{{ route('admin.userBpsIndex') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">User BPS</span></div><div class="clearfix"></div></a>
								</li>

							</ul>
						</li>
						{{-- DATA MASTER --}}

						{{-- WALIDATA (PROSES VERIFIKASI DATA STATISTIK) --}}
						@php
							$admin_count_verif = DB::table('jenis_data')->where('status_verifikasi', 'walidata')->where('status_publish', 0)->count();
						@endphp
						<li>
							<a href="{{ route('admin.walidataIndex') }}">
								<div class="pull-left">
									<i class="ti-bar-chart-alt mr-10"></i>
									<span class="right-nav-text">Walidata 
										@if ($admin_count_verif > 0)
											<sup class="badge badge-danger">
												{{ $admin_count_verif }}
											</sup>
										@endif
									</span>
								</div>
								<div class="clearfix"></div>
							</a>
						</li>
						{{-- WALIDATA (PROSES VERIFIKASI DATA STATISTIK) --}}

						{{-- RENDUK --}}
						<li>
							<a href="{{ route('admin.rendukIndex') }}"><div class="pull-left"><i class="ti-bar-chart-alt mr-10"></i><span class="right-nav-text">Data Renduk</span></div><div class="clearfix"></div></a>
						</li>
						{{-- RENDUK --}}

						{{-- INTEGRASI --}}
						<li>
							<a href="javascript:void(0);" data-toggle="collapse" data-target="#data-master">
								<div class="pull-left">
									<i class="ti-loop mr-10"></i>
									<span class="right-nav-text">Integrasi</span>
								</div>
								<div class="pull-right"><i class="ti-angle-down"></i></div>
								<div class="clearfix"></div>
							</a>
							<ul id="data-master" class="collapse collapse-level-1">
								<li>
									<a href="{{ route('admin.EwalidataIndex') }}"><div class="pull-left"><i class="ti-layout-list-thumb-alt mr-10"></i><span class="right-nav-text">E-Walidata</span></div><div class="clearfix"></div></a>
								</li>

								<li>
									<a href="{{ route('admin.rumahSewaIndex') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Rumah Sewa</span></div><div class="clearfix"></div></a>
								</li>

								<li>
									<a href="{{ route('admin.dataKesehatanIndex') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Data Kesehatan</span></div><div class="clearfix"></div></a>
								</li>
							</ul>
						</li>
						{{-- INTEGRASI --}}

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
							<a href="javascript:void(0);" data-toggle="collapse" data-target="#data-master">
								<div class="pull-left">
									<i class="ti-server mr-10"></i>
									<span class="right-nav-text">Lain-lain</span>
								</div>
								<div class="pull-right"><i class="ti-angle-down"></i></div>
								<div class="clearfix"></div>
							</a>
							<ul id="data-master" class="collapse collapse-level-1">
								<li>
									<a href="{{ route('admin.jadwalRilisStatistikIndex') }}"><div class="pull-left"><i class="ti-calendar mr-10"></i><span class="right-nav-text">Jadwal Rilis Statistik</span></div><div class="clearfix"></div></a>
								</li>

								<li>
									<a href="{{ route('admin.LogFileDownloadIndex') }}"><div class="pull-left"><i class="ti-layout-list-post mr-10"></i><span class="right-nav-text">Log File Download</span></div><div class="clearfix"></div></a>
								</li>

								<li>
									<a href="{{ route('admin.kritikSaranIndex') }}"><div class="pull-left"><i class="ti-list mr-10"></i><span class="right-nav-text">Kritik & Saran</span></div><div class="clearfix"></div></a>
								</li>
							</ul>
						</li>

					{{-- SKPD --}}
					@elseif (Auth::user()->role_id == 2)
						<li>
							<a href="{{ route('user.index') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Dashboard</span></div><div class="clearfix"></div></a>
						</li>

						{{-- <li>
							<a href="{{ route('user.jenis_data') }}"><div class="pull-left"><i class="ti-bar-chart mr-10"></i><span class="right-nav-text">Data Statistik</span></div><div class="clearfix"></div></a>
						</li> --}}

						<li>
							<a href="{{ route('user.profile.index') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">Profil</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('user.rendukIndex') }}"><div class="pull-left"><i class="ti-bar-chart-alt mr-10"></i><span class="right-nav-text">Data Renduk</span></div><div class="clearfix"></div></a>
						</li>


					{{-- WALIDATA PENDUKUNG (SEKRETARIS SKPD) --}}
					@elseif (Auth::user()->role_id == 3)
						<li>
							<a href="{{ route('walidataPendukung.index') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Dashboard</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('walidataPendukung.profile.index') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">Profil</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('walidataPendukung.rendukIndex') }}"><div class="pull-left"><i class="ti-bar-chart-alt mr-10"></i><span class="right-nav-text">Data Renduk</span></div><div class="clearfix"></div></a>
						</li>


					{{-- BPS (BADAN PUSAT STATISTIK) --}}
					@elseif (Auth::user()->role_id == 4)
						<li>
							<a href="{{ route('bps.index') }}"><div class="pull-left"><i class="ti-home mr-10"></i><span class="right-nav-text">Dashboard</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('bps.profile.index') }}"><div class="pull-left"><i class="ti-user mr-10"></i><span class="right-nav-text">Profil</span></div><div class="clearfix"></div></a>
						</li>

						<li>
							<a href="{{ route('bps.rendukIndex') }}"><div class="pull-left"><i class="ti-bar-chart-alt mr-10"></i><span class="right-nav-text">Data Renduk</span></div><div class="clearfix"></div></a>
						</li>
					@endif
					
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


    {{-- mask js --}}
    <script src="{{ asset('assets/jquery.mask.js') }}"></script>

	
	<!-- Chartist JavaScript -->
	<script src="{{ asset('vendors/bower_components/chartist/dist/chartist.min.js') }}"></script>
	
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

		function showLoader() {
			document.getElementById('loader-overlay').style.display = 'flex';
		}

		function hideLoader() {
			document.getElementById('loader-overlay').style.display = 'none';
		}

		// CARA PENGGUNAAN LOADER JIKA MENGGUNAKAN AJAX
		// $('#myButton').on('click', function () {
		// 	showLoader();

		// 	$.ajax({
		// 		url: '/proses',
		// 		method: 'POST',
		// 		data: { id: 1 },
		// 		success: function (response) {
					
		// 		},
		// 		complete: function () {
		// 			hideLoader();
		// 		}
		// 	});
		// });
	</script>

	@stack('script')
</body>

</html>
