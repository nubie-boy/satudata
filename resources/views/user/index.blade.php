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
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-dark block counter"><span class="counter-anim">914,001</span></span>
													<span class="capitalize-font block">visits</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="icon-globe data-right-rep-icon"></i>
												</div>
											</div>
											<div class="progress-anim">
												<div class="progress">
													<div class="progress-bar progress-bar-orange
													wow animated progress-animated" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-dark block counter"><span class="counter-anim">46.41</span>%</span>
													<span class="capitalize-font block">bounce rate</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="icon-eye  data-right-rep-icon"></i>
												</div>
											</div>
											<div class="progress-anim">
												<div class="progress">
													<div class="progress-bar progress-bar-orange
													wow animated progress-animated" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
												</div>
											</div>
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