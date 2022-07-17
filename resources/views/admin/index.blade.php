@extends('layouts.admin')
@push('css')
	<!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/>
	
	<!-- Chartist CSS -->
	<link href="{{ asset('vendors/bower_components/chartist/dist/chartist.min.css')}}" rel="stylesheet" type="text/css"/>
@endpush
@section('content')
            <div class="container pt-30">
				<!-- Row -->
				<div class="row">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-sm-6 col-xs-12">
								<div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
									<div class="panel-wrapper collapse in">
										<div class="panel-body pa-0">
											<div class="sm-data-box">
												<div class="container-fluid">
													<div class="row">
														<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
															<span class="txt-light block counter"><span class="counter-anim">{{ $skpd }}</span></span>
															<span class="capitalize-font block">Data SKPD</span>
														</div>
														<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
															<i class="fa fa-users data-right-rep-icon"></i>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-6 col-xs-12">
								<div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
									<div class="panel-wrapper collapse in">
										<div class="panel-body pa-0">
											<div class="sm-data-box">
												<div class="container-fluid">
													<div class="row">
														<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
															<span class="txt-light block counter"><span class="counter-anim">{{ $count_data_statistik }}</span></span>
															<span class="capitalize-font block">Semua Data Statistik</span>
														</div>
														<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
															<i class="fa fa-bar-chart  data-right-rep-icon"></i>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="col-sm-12 col-xs-12">
								<div class="panel panel-primary border-panel card-view">
									<div class="panel-heading">
										<div class="pull-left">
											<h6 class="panel-title txt-light">Data Statistik</h6>
										</div>
										<div class="clearfix"></div>
									</div>
									<div class="panel-wrapper collapse in">
										<div class="panel-body">
											<div class="table-responsive">
												<table id="datable_1" class="table table-hover table-striped">
													<thead>
														<tr>
															<th>Jenis Data</th>
															<th>tahun</th>
															<th>Aksi</th>
														</tr>
													</thead>
													<tbody>
														@foreach ($jenis_data as $item)
														<tr>
															<td>{{ $item->jenis_data }}</td>
															<td>{{ $item->tahun }}</td>
															<td>
																@if ($item->data_attribute)
																<a href="{{ route('admin.data_statistik', $item->uuid) }}" class="btn btn-info btn-icon left-icon btn-xs"><i class="fa fa-eye"></i>Lihat Data</a>
															@endif
															</td>
														</tr>
														@endforeach
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="col-sm-12 col-xs-12">
								<div class="panel panel-default border-panel card-view panel-refresh">
									<div class="refresh-container">
										<div class="la-anim-1"></div>
									</div>
									<div class="panel-heading">
										<div class="pull-left">
											<h6 class="panel-title txt-dark">user statistics</h6>
										</div>
										<div class="pull-right">
											<a href="#" class="pull-left inline-block refresh mr-15">
												<i class="zmdi zmdi-replay"></i>
											</a>
											<a href="#" class="pull-left inline-block full-screen mr-15">
												<i class="zmdi zmdi-fullscreen"></i>
											</a>
											<div class="pull-left inline-block dropdown">
												<a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false" role="button"><i class="zmdi zmdi-more-vert"></i></a>
												<ul class="dropdown-menu bullet dropdown-menu-right"  role="menu">
													<li role="presentation"><a href="javascript:void(0)" role="menuitem"><i class="icon wb-reply" aria-hidden="true"></i>Devices</a></li>
													<li role="presentation"><a href="javascript:void(0)" role="menuitem"><i class="icon wb-share" aria-hidden="true"></i>General</a></li>
													<li role="presentation"><a href="javascript:void(0)" role="menuitem"><i class="icon wb-trash" aria-hidden="true"></i>Referral</a></li>
												</ul>
											</div>
										</div>
										<div class="clearfix"></div>
									</div>
									<div class="panel-wrapper collapse in">
										<div class="panel-body">
											<div id="ct_chart_2" class="" style="height:326px;"></div>
											<ul class="flex-stat mt-40">
												<li>
													<span class="block">Weekly Users</span>
													<span class="block txt-dark weight-500 font-18"><span class="counter-anim">3,24,222</span></span>
												</li>
												<li>
													<span class="block">Monthly Users</span>
													<span class="block txt-dark weight-500 font-18"><span class="counter-anim">1,23,432</span></span>
												</li>
												<li>
													<span class="block">Trend</span>
													<span class="block">
														<i class="zmdi zmdi-trending-up txt-success font-24"></i>
													</span>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
							
						</div>

					<div class="row">
						<div class="col-sm-8 col-xs-12">
							<div class="panel panel-default border-panel card-view panel-refresh">
								<div class="refresh-container">
									<div class="la-anim-1"></div>
								</div>
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">social campaigns</h6>
									</div>
									<div class="pull-right">
										<a href="#" class="pull-left inline-block refresh mr-15">
											<i class="zmdi zmdi-replay"></i>
										</a>
										<a href="#" class="pull-left inline-block full-screen mr-15">
											<i class="zmdi zmdi-fullscreen"></i>
										</a>
										<div class="pull-left inline-block dropdown">
											<a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false" role="button"><i class="zmdi zmdi-more-vert"></i></a>
											<ul class="dropdown-menu bullet dropdown-menu-right"  role="menu">
												<li role="presentation"><a href="javascript:void(0)" role="menuitem"><i class="icon wb-reply" aria-hidden="true"></i>Edit</a></li>
												<li role="presentation"><a href="javascript:void(0)" role="menuitem"><i class="icon wb-share" aria-hidden="true"></i>Delete</a></li>
												<li role="presentation"><a href="javascript:void(0)" role="menuitem"><i class="icon wb-trash" aria-hidden="true"></i>New</a></li>
											</ul>
										</div>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body row pa-0">
										<div class="table-wrap">
											<div class="table-responsive">
												<table class="table table-hover mb-0">
													<thead>
														<tr>
															<th>Campaign</th>
															<th>Client</th>
															<th>Changes</th>
															<th>Budget</th>
															<th>Status</th>
														</tr>
													</thead>
													<tbody>
														<tr>
															<td><span class="txt-dark weight-500">Facebook</span></td>
															<td>Beavis</td>
															<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>2.43%</span></span></td>
															<td>
																<span class="txt-dark weight-500">$1478</span>
															</td>
															<td>
																<span class="label label-warning">Active</span>
															</td>
														</tr>
														<tr>
															<td><span class="txt-dark weight-500">Youtube</span></td>
															<td>Felix</td>
															<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>1.43%</span></span></td>
															<td>
																<span class="txt-dark weight-500">$951</span>
															</td>
															<td>
																<span class="label label-danger">Closed</span>
															</td>
														</tr>
														<tr>
															<td><span class="txt-dark weight-500">Twitter</span></td>
															<td>Cannibus</td>
															<td><span class="txt-danger"><i class="zmdi zmdi-caret-down mr-10 font-20"></i><span>-8.43%</span></span></td>
															<td>
																<span class="txt-dark weight-500">$632</span>
															</td>
															<td>
																<span class="label label-default">Hold</span>
															</td>
														</tr>
														<tr>
															<td><span class="txt-dark weight-500">Spotify</span></td>
															<td>Neosoft</td>
															<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>7.43%</span></span></td>
															<td>
																<span class="txt-dark weight-500">$325</span>
															</td>
															<td>
																<span class="label label-default">Hold</span>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>	
									</div>	
								</div>
							</div>
						</div>

						<div class="col-sm-4 col-xs-12">
								<div class="panel panel-default border-panel card-view">
									<div class="panel-heading">
										<div class="pull-left">
											<h6 class="panel-title txt-dark">Timelines</h6>
										</div>
										<div class="clearfix"></div>
									</div>
									<div class="panel-wrapper collapse in">
										<div class="panel-body">
											<div class="streamline user-activity">
												<div class="sl-item">
													<a href="javascript:void(0)">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="{{ asset('img/user/user.png')}}" alt="avatar"/>
														</div>
														<div class="sl-content">
															<p class="inline-block"><span class="capitalize-font txt-orange mr-5 weight-500">Clay Masse</span><span>invited to join the meeting in the conference room at 9.45 am</span></p>
															<span class="block txt-grey font-12 capitalize-font">3 Min</span>
														</div>
													</a>
												</div>

												<div class="sl-item">
													<a href="javascript:void(0)">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="{{ asset('img/user/user1.png')}}" alt="avatar"/>
														</div>
														<div class="sl-content">
															<p class="inline-block"><span class="capitalize-font txt-orange mr-5 weight-500">Evie Ono</span><span>added three new photos in the library</span></p>
															<div class="activity-thumbnail">
																<img src="{{ asset('img/user/thumb-1.jpg') }}" alt="thumbnail"/>
																<img src="{{ asset('img/user/thumb-1.jpg') }}" alt="thumbnail"/>
																<img src="{{ asset('img/user/thumb-1.jpg') }}" alt="thumbnail"/>
															</div>
															<span class="block txt-grey font-12 capitalize-font">8 Min</span>
														</div>
													</a>	
												</div>

												<div class="sl-item">
													<a href="javascript:void(0)">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="{{ asset('img/user/user2.png')}}" alt="avatar"/>
														</div>
														<div class="sl-content">
															<p class="inline-block"><span class="capitalize-font txt-orange mr-5 weight-500">madalyn rascon</span><span>assigned a new task</span></p>
															<span class="block txt-grey font-12 capitalize-font">28 Min</span>
														</div>
													</a>	
												</div>

												<div class="sl-item">
													<a href="javascript:void(0)">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="{{ asset('img/user/user3.png')}}" alt="avatar"/>
														</div>
														<div class="sl-content">
															<p class="inline-block"><span class="capitalize-font txt-orange mr-5 weight-500">Ezequiel Merideth</span><span>completed project wireframes</span></p>
															<span class="block txt-grey font-12 capitalize-font">yesterday</span>
														</div>
													</a>	
												</div>
												
												<div class="sl-item">
													<a href="javascript:void(0)">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="{{ asset('img/user/user4.png')}}" alt="avatar"/>
														</div>
														<div class="sl-content">
															<p class="inline-block"><span class="capitalize-font txt-orange mr-5 weight-500">jonnie metoyer</span><span>created a group 'Hencework' in the discussion forum</span></p>
															<span class="block txt-grey font-12 capitalize-font">18 feb</span>
														</div>
													</a>
												</div>
											</div>
										</div>
									</div>
								</div>
						</div>
					</div>
					
					</div>

				</div>
				<!-- /Row -->

			</div>
			
@endsection
@push('script')
	<script src="{{ asset('assets/dist/js/dashboard-data.js') }}"></script>
@endpush