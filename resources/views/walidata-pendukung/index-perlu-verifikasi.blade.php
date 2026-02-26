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

		.pagination>li>a, .pagination>li>span {
            color: #0092ee;
        }

        .pagination>li.active>a, .pagination>li.active>span {
            background-color: #0092ee !important;
        }

        .pagination>.disabled>a, .pagination>.disabled>a:focus, .pagination>.disabled>a:hover, .pagination>.disabled>span, .pagination>.disabled>span:focus, .pagination>.disabled>span:hover {
            color: #0092ee;
        }

        .input-group {
            position: relative;
        }

        .input-group .clear-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            color: #aaa;
            display: none; /* disembunyikan dulu */
        }

        .clear-btn {
            z-index: 10;
        }

        .form-control-cari {
            padding-right: 30px; /* beri ruang untuk tombol X */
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

								<div class="pull-right">
									<h6 class="panel-title txt-light">Perlu Verifikasi</h6>
								</div>

								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">

									{{-- PANEL PENCARIAN --}}
									<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
										<div style="min-width: 250px; width: 350px;">
											<div class="input-group">
												<span class="input-group-addon"><i class="fa fa-search"></i></span>
												<input type="text" id="cari" class="form-control form-control-cari" onkeyup="searchTable(); toggleClearButton();" oninput="toggleClearButton()" placeholder="Cari di halaman ini...">
												<button type="button" class="clear-btn" onclick="clearInput()">&#10005;</button>
											</div>
										</div>
										
										<div style="min-width: 350px; width: 500px;">
											<form action="{{ route('walidataPendukung.statistikCariPerluVerifikasi') }}" method="GET" class="d-inline">
												<div class="input-group">
													<input type="text" name="k" class="form-control" placeholder="Cari judul data/penyelenggara" required>
													<span class="input-group-btn">
														<button type="submit" class="btn btn-primary" id="btn-cari">Cari</button>
														<div class="btn-group">
															<div class="dropdown">
																<button aria-expanded="false" data-toggle="dropdown" class="btn btn-info dropdown-toggle " type="button">Filter Data <span class="caret"></span></button>
																<ul role="menu" class="dropdown-menu">
																	<li><a href="{{ route('walidataPendukung.indexPerluVerifikasi') }}"><i class="fas fa-exclamation-triangle"></i> Perlu Verifikasi</a></li>
																	<li class="divider"></li>
																	<li><a href="{{ route('walidataPendukung.index') }}"><i class="fa fa-bar-chart-o"></i> Semua Data</a></li>
																</ul>
															</div>
														</div>
													</span> 
												</div>
											</form>
										</div>
									</div>

									<hr>

									<div class="table-wrap">
										<div class="table-responsive">
											<table id="tabel-data" class="table table-bordered table-striped display">
												<thead class="bg-primary">
													<tr>
														<th rowspan="2">No</th>
														<th rowspan="2">Judul Data</th>
														<th rowspan="2">Penyelenggara</th>
														<th rowspan="2">Tahun</th>
														<th colspan="3">Status Verifikasi</th>
														<th rowspan="2">Publish</th>
														<th rowspan="2" style="width: 20%">Aksi</th>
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

											@if (request()->query('k'))
												<div style="display: flex;">
													<span style="font-weight: bold; color: black; font-size: 16px;">Jumlah data : {{ $jenis_data->count() }}</span>
												</div>
											@else
												<div style="display: flex; justify-content: space-between;">
													<span style="font-weight: bold; color: black; font-size: 16px;">Data per halaman : {{ $get_jenis_data->perPage() }}</span>
													<span style="font-weight: bold; color: black; font-size: 16px;">Jumlah semua data : {{ $get_jenis_data->total() }}</span>
												</div>

												{{-- PAGINATE LINK --}}
												<div class="row">
													<div class="col-md-12 pagi-area text-center">
														<nav aria-label="navigation">
															<ul class="pagination pagination-lg">

																{{-- PREVIOUS PAGE --}}
																@if ($get_jenis_data->onFirstPage())
																	<li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-left"></i></a></li>
																@else
																<li class="page-item">
																	<a class="page-link" title="Halaman sebelumnya" href="{{ $get_jenis_data->previousPageUrl() }}">
																		<i class="fas fa-angle-left"></i>
																	</a>
																</li>
																@endif
																

																{{-- PAGINATION LINKS --}}
																@foreach ($get_jenis_data->links()->elements as $element)
																	@if (is_string($element))
																		<span class="dots">{{ $element }}</span>
																	@elseif (is_array($element))
																		@foreach ($element as $page => $url)
																			@if ($page == $get_jenis_data->currentPage())
																				<li class="page-item active">
																					<a class="page-link" href="javascript:void(0)">{{ $page }}</a>
																				</li>
																			@else
																				<li class="page-item">
																					<a class="page-link" href="{{ $url }}">{{ $page }}</a>
																				</li>
																			@endif
																		@endforeach
																	@endif
																@endforeach


																{{-- NEXT PAGE --}}
																@if ($get_jenis_data->hasMorePages())
																	<li class="page-item">
																		<a class="page-link" title="Halaman selanjutnya" href="{{ $get_jenis_data->nextPageUrl() }}">
																			<i class="fas fa-angle-right"></i>
																		</a>
																	</li>
																@else
																	<li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-angle-right"></i></a></li>
																@endif
															</ul>
														</nav>
													</div>
												</div>

											@endif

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
		// PENCARIAN
		// HAPUS TEKS PENCARIAN HALAMAN INI
        function clearInput() {
            const input = document.getElementById('cari');
            input.value = '';
            toggleClearButton();
            searchTable(); // opsional: panggil fungsi pencarian ulang
        }

        function toggleClearButton() {
            const input = document.getElementById('cari');
            const clearBtn = input.nextElementSibling;
            clearBtn.style.display = input.value ? 'block' : 'none';
        }


        function searchTable() {
            var input, filter, table, tr, td, i, j, txtValue;
            input = document.getElementById("cari");
            filter = input.value.toLowerCase();
            table = document.getElementById("tabel-data");
            tr = table.getElementsByTagName("tr");

            for (i = 1; i < tr.length; i++) {
                tr[i].style.display = "none"; // sembunyikan baris
                td = tr[i].getElementsByTagName("td");

                for (j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            tr[i].style.display = ""; // tampilkan jika cocok
                            break;
                        }
                    }
                }
            }
        }

		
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