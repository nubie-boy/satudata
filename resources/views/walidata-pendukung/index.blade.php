@extends('layouts.admin')
@push('css')
	<!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/>
	
	<!-- Chartist CSS -->
	<link href="{{ asset('vendors/bower_components/chartist/dist/chartist.min.css')}}" rel="stylesheet" type="text/css"/>

	<style>
        table thead tr th {
            text-align: center;
            color: white !important;
        }

		table tbody tr td {
			vertical-align: top !important;
            max-width: 150px !important;
			white-space: normal !important;
			word-wrap: break-word;
		}

		ul.a {
			list-style-type: square;
		}

		.inline-container {
			margin-top: 5px;
			display: inline-block;
			vertical-align: middle;
		}

		.inline-image {
			width: 30px;  /* Adjust the size as needed */
			height: 30px;
			vertical-align: middle;  /* Aligns the image with the text */
		}

		.inline-text {
			vertical-align: middle;  /* Ensures text stays vertically aligned */
			font-size: 12px;
			font-weight: bold;
			color: black;
		}
    </style>
@endpush
@section('content')
	<div class="container pt-30">
		<!-- Row -->
		<div class="row">
			<div class="col-lg-12">
				<div class="row">
					<div class="col-sm-12 col-xs-12">
						<div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter">
														{{ Auth::user()->walidata_pendukung->skpd->nama_skpd }}
													</span>
													<span class="capitalize-font block">SKPD (Walidata Pendukung)</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="fa fa-user data-right-rep-icon"></i>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					{{-- <div class="col-sm-4 col-xs-12">
						<div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box">
										<div class="container-fluid">
											<div class="row">
												<a href="{{ route('user.jenis_data') }}" style="color: white;">
													<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
														<span class="txt-light block counter"><span class="counter-anim">{{ $count_data_statistik }}</span></span>
														<span class="capitalize-font block">Semua Data Statistik</span>
													</div>
													<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
														<i class="fa fa-bar-chart  data-right-rep-icon"></i>
													</div>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div> --}}
					<div class="col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim">{{ $count_data_statistik_publish }}</span></span>
													<span class="capitalize-font block">Data Statistik di Publish</span>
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
					<div class="col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0" style="background-color: #0092ee; color: white;">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim">{{ $count_data_statistik_tahun_ini }}</span></span>
													<span class="capitalize-font block">Data Statistik Tahun {{ date('Y') - 1 }}</span>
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

					<div class="col-sm-12 col-xs-12" style="margin-top: 15px;">
						<div class="panel panel-primary border-panel card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-light">Data Statistik</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">

									<div class="table-wrap">
										<div class="table-responsive">
											<table id="datable_1" class="table table-bordered table-striped display">
												<thead class="bg-primary">
													<tr>
														<th rowspan="2">No</th>
														<th rowspan="2">Judul Data</th>
														<th rowspan="2">Penyelenggara</th>
														<th rowspan="2">Tahun</th>
														<th colspan="3">Status Verifikasi</th>
														<th rowspan="2">Publish</th>
														<th rowspan="2">Aksi</th>
													</tr>
													<tr>
														<th>Walidata Pendukung</th>
														<th>Walidata</th>
														<th>BPS</th>
													</tr>
												</thead>
												<tbody>
													@foreach ($jenis_data as $item)
													<tr style="background-color: {{ $item->sts_warna }}">
															<td align="center">{{ $loop->iteration }}</td>
															<td>{{ $item->jenis_data }}</td>
															<td>{{ $item->skpd->nama_skpd }}</td>
															<td align="center">{{ $item->tahun }}</td>
															<td>
																@if ($item->verifikasi->where('verifikator', 'walidata pendukung')->count() > 0)
																	<div class="streamline user-activity">

																		@foreach ($item->verifikasi->where('verifikator', 'walidata pendukung') as $verif)
																		<div class="sl-item">
																			<a href="javascript:void(0)">
																				<div class="sl-avatar avatar avatar-sm avatar-circle">
																					<img class="img-responsive img-circle" src="{{ asset('img/rec.png') }}" alt="avatar" style="width: 20px !important; height: 20px !important;">
																				</div>

																				
																				<div class="sl-content">

																					@if ($verif->status_verifikasi == "Perlu Perbaikan")
																						<div style="font-style: italic; font-size: 11px;">{{ $verif->status_verifikasi }}</div>
																					@endif

																					<p class="inline-block" style="line-height: 1.2">
																						<span>
																							@if ($verif->status_verifikasi == "Perlu Perbaikan")
																								{{ $verif->keterangan }}
																							@elseif ($verif->status_verifikasi == "Sudah Verifikasi")
																								Verifikasi
																							@else
																								{{ $verif->status_verifikasi }}
																							@endif
																						</span>
																					</p>
																					<span class="block txt-grey font-12 capitalize-font">
																						<i class="fa fa-calendar"></i>
																						{{ \carbon\carbon::parse($verif->created_at)->format('d-m-Y') }} |
																						{{ \carbon\carbon::parse($verif->created_at)->format('H:i') }}
																					</span>
																				</div>
																			</a>
																		</div>
																		@endforeach

																	</div>
																@else
																	Belum Verifikasi
																@endif
															</td>
															<td>
																@if ($item->verifikasi->where('verifikator', 'walidata')->count() > 0)
																<div class="streamline user-activity">
			
																	@foreach ($item->verifikasi->where('verifikator', 'walidata') as $verif)
																	<div class="sl-item">
																		<a href="javascript:void(0)">
																			<div class="sl-avatar avatar avatar-sm avatar-circle">
																				<img class="img-responsive img-circle" src="{{ asset('img/rec.png') }}" alt="avatar" style="width: 20px !important; height: 20px !important;">
																			</div>

																			
																			<div class="sl-content">

																				@if ($verif->status_verifikasi == "Perlu Perbaikan")
																					<div style="font-style: italic; font-size: 11px;">{{ $verif->status_verifikasi }}</div>
																				@endif

																				<p class="inline-block" style="line-height: 1.2">
																					<span>
																						@if ($verif->status_verifikasi == "Perlu Perbaikan")
																								{{ $verif->keterangan }}
																							@elseif ($verif->status_verifikasi == "Sudah Verifikasi")
																								Verifikasi
																							@else
																								{{ $verif->status_verifikasi }}
																							@endif
																					</span>
																				</p>
																				<span class="block txt-grey font-12 capitalize-font">
																					<i class="fa fa-calendar"></i>
																					{{ \carbon\carbon::parse($verif->created_at)->format('d-m-Y') }} |
																					{{ \carbon\carbon::parse($verif->created_at)->format('H:i') }}
																				</span>
																			</div>
																		</a>
																	</div>
																	@endforeach
			
																</div>
															@else
																Belum Verifikasi
															@endif
															</td>
															<td>
																@if ($item->verifikasi->where('verifikator', 'bps')->count() > 0)
																<div class="streamline user-activity">
			
																	@foreach ($item->verifikasi->where('verifikator', 'bps') as $verif)
																	<div class="sl-item">
																		<a href="javascript:void(0)">
																			<div class="sl-avatar avatar avatar-sm avatar-circle">
																				<img class="img-responsive img-circle" src="{{ asset('img/rec.png') }}" alt="avatar" style="width: 20px !important; height: 20px !important;">
																			</div>

																			
																			<div class="sl-content">

																				@if ($verif->status_verifikasi == "Perlu Perbaikan")
																					<div style="font-style: italic; font-size: 11px;">{{ $verif->status_verifikasi }}</div>
																				@endif

																				<p class="inline-block" style="line-height: 1.2">
																					<span>
																						@if ($verif->status_verifikasi == "Perlu Perbaikan")
																							{{ $verif->keterangan }}
																						@elseif ($verif->status_verifikasi == "Sudah Verifikasi")
																							Verifikasi
																						@else
																							{{ $verif->status_verifikasi }}
																						@endif
																					</span>
																				</p>
																				<span class="block txt-grey font-12 capitalize-font">
																					<i class="fa fa-calendar"></i>
																					{{ \carbon\carbon::parse($verif->created_at)->format('d-m-Y') }} |
																					{{ \carbon\carbon::parse($verif->created_at)->format('H:i') }}
																				</span>
																			</div>
																		</a>
																	</div>
																	@endforeach
			
																</div>
															@else
																Belum Verifikasi
															@endif
															</td>
															<td align="center">
																@if ($item->status_publish == 0)
																	<span class="badge badge-danger"><i class="fa fa-times"></i></span>
																@else
																	<span class="badge badge-success"><i class="fa fa-check"></i></span>
																@endif
															</td>
															<td align="center">
																@if ($item->data_attribute)
																	<a href="{{ route('walidataPendukung.data_statistik', $item->uuid) }}"
																		class="btn btn-info btn-icon left-icon btn-xs mb-5"><i
																			class="fa fa-bar-chart"></i>Data Statistik</a>
																	
																	<br>
																@endif

																@if ($item->status_verifikasi == "walidata pendukung")
																	<div class="inline-container">
																		<img src="{{ asset('img/warning.png') }}" alt="Image" class="inline-image">
																		<span class="inline-text">PERLU VERIFIKASI</span>
																	</div>
																@endif

																@if ($item->status_verifikasi != "walidata pendukung" AND $formVerifikasi->where('jenis_data_id', $item->id)->where('verifikator', 'Walidata')->first() == NULL AND $formVerifikasi->where('jenis_data_id', $item->id)->where('verifikator', 'Walidata Pendukung')->first() != NULL)
																		<button type="button" data-id="{{ $item->id }}" data-uuid={{ $item->uuid }} data-name="{{ $item->jenis_data }}" class="btn btn-dark btn-xs btn-icon left-icon tombol-batal-verifikasi"> <i class="fa fa-times-circle"></i>
																			Batal Verifikasi
																		</button>
																@endif
		
		
																{{-- <a href="{{ route('user.jenis_data_edit', $item->uuid) }}"
																	class="btn btn-success btn-icon left-icon btn-xs tombol-edit mb-5"><i
																		class="fa fa-edit"></i>Edit</a>
																
																@if ($item->data_statistik->count() > 0)
																	<br>

																	<a href="#" class="btn btn-dark btn-icon left-icon btn-xs tombol-edit">
																		<i class="fa fa-send"></i> Ajukan
																	</a>
																@endif --}}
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
					</div>

				</div>
				{{-- row --}}
			
			</div>

		</div>
		<!-- /Row -->

		@include('walidata-pendukung.data-statistik.modal-batal-verifikasi')

	</div>
			
@endsection
@push('script')
	<script>
		$(".tombol-batal-verifikasi").click(function () {
            var id = $(this).data('id');
            var uuid = $(this).data('uuid');
            var name = $(this).data('name');

            $("#id_verifikasi_batal").val(id);
            $("#uuid_jenis_data_batal").val(uuid);
            $("#nama_jenis_data").html(name);
            $("#modal-batal-verifikasi").modal('show');
        });
	</script>

	<script src="{{ asset('assets/dist/js/dashboard-data.js') }}"></script>
@endpush