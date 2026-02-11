@extends('layouts.admin')
@section('content')

<div class="container">
				
    <!-- Title -->
    <div class="row heading-bg">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h5 class="txt-dark">Data Renduk</h5>
        </div>
        <!-- Breadcrumb -->
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
            <li><a href="#">Dashboard</a></li>
            <li class="active"><span>Renduk</span></li>
            </ol>
        </div>
        <!-- /Breadcrumb -->
    </div>
    <!-- /Title -->
				
    <!-- Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">

                    @if ($data->count() <= 0)
                        <div class="pull-left">
                            <a href="{{ route('admin.renduktarikDataSkpd') }}" class="btn btn-primary btn-icon left-icon"> <i class="fa fa-retweet"></i>
                                Tarik Data SKPD
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    @endif
                
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
								<table id="datable_1" class="table table-hover table-bordered table-striped display" >
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Unit Kerja</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td align="center">{{ $loop->iteration }}</td>
                                                <td align="left">{{ $item->skpd->nama_skpd }}</td>
                                                <td align="center">
                                                    <a href="{{ route('admin.rendukDetail', $item->uuid) }}" class="btn btn-info btn-icon left-icon btn-xs"><i class="fa fa-eye"></i>Detail</a>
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
    <!-- /Row -->
</div>

@endsection

@push('script')    
<script src="{{ asset('assets/axios.js') }}"></script>
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <script>
                toastr.error('{{ $error }}')
            </script>
        @endforeach
    @endif
@endpush