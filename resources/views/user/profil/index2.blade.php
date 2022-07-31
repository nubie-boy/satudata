@extends('layouts.admin')
@section('content')
<div class="container pt-30">
    <!-- Row -->
    <div class="row">
        <div class="col-sm-4">
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default card-view  pa-0">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body  pa-0">
                                <div class="profile-box">
                                    <div class="profile-cover-pic" style="min-height: 120px !important;"></div>
                                    <div class="profile-info text-center">
                                        <div class="profile-img-wrap">
                                            <img class="inline-block mb-10" src="{{ asset('img/man-icon.png') }}" alt="user"/>
                                            
                                        </div>	
                                        <h5 class="block mt-10 weight-500 capitalize-font txt-dark">{{ $data->nama_skpd }}</h5>
                                        <span class="block mb-5">{{ $data->email }}</span>
                                    </div>	
                                    <div class="social-info" style="background-color: #0092ee; color: white;">
                                        <div class="row">
                                            <div class="col-xs-12 text-center">
                                                <span class="counts block head-font txt-bold"><span class="counter-anim">{{ $data->jenis_data->count() }}</span></span>
                                                <span class="counts-text block txt-light">Jumlah Semua Data Statistik</span>
                                            </div>
                                            {{-- <div class="col-xs-6 text-center">
                                                <span class="counts block head-font txt-bold"><span>{{ $data->email }}</span></span>
                                                <span class="counts-text block txt-light">email</span>
                                            </div> --}}
                                            {{-- <div class="col-xs-4 text-center">
                                                <span class="counts block head-font txt-bold"><span>drpdbjm@gmail.com</span></span>
                                                <span class="counts-text block txt-light">email</span>
                                            </div> --}}
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>	
        </div>	
        <div class="col-sm-8">
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default card-view pa-0">
                        <div class="panel-wrapper collapse in">
                            <div  class="panel-body pb-0">
                                <div  class="tab-struct custom-tab-1">
                                    <ul role="tablist" class="nav nav-tabs nav-tabs-responsive" id="myTabs_8">
                                        <li class="active" role="presentation"><a  data-toggle="tab" id="profil_tab_8" role="tab" href="#profil" aria-expanded="false"><span>Profil</span></a></li>
                                        <li role="presentation" class=""><a  data-toggle="tab" id="edit_username_tab_8" role="tab" href="#edit_username" aria-expanded="false"><span>Edit Username</span></a></li>
                                        <li role="presentation" class=""><a  data-toggle="tab" id="edit_password_tab_8" role="tab" href="#edit_password" aria-expanded="false"><span>Edit Password</span></a></li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent_8">

                                        <div  id="profil" class="tab-pane fade active in" role="tabpanel">
                                            <div class="col-md-12">
                                                <div class="form-wrap">
                                                    <form action="{{ route('user.profile.edit', $data->uuid) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')

                                                        <div class="form-group">
                                                            <label class="control-label mb-10">Nama SKPD</label>
                                                            <input type="text" class="form-control" name="nama_skpd" value="{{ $data->nama_skpd }}" required>
                                                            @error('nama_skpd')
                                                                <span style="color: red; font-size: 12px;">{{ $message }}</span>  
                                                            @enderror
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="control-label mb-10">Email</label>
                                                            <input type="text" class="form-control" name="email" value="{{ $data->email }}">
                                                            @error('email')
                                                                <span style="color: red; font-size: 12px;">{{ $message }}</span>  
                                                            @enderror
                                                        </div>

                                                        <div class="form-actions mt-10">			
                                                            <button type="submit" class="btn btn-primary mr-10 mb-30">Update profil</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                                                                
                                        <div  id="edit_username" class="tab-pane fade" role="tabpanel">
                                            <!-- Row -->
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="">
                                                        <div class="panel-wrapper collapse in">
                                                            <div class="panel-body pa-0">
                                                                <div class="col-sm-12 col-xs-12">
                                                                    <div class="form-wrap">
                                                                        <form action="{{ route('user.profile.edit.username', $data->user_id) }}" method="POST">
                                                                            @csrf
                                                                            @method('PUT')

                                                                            <div class="form-group">
                                                                                <label class="control-label mb-10">Username</label>
                                                                                <input type="text" class="form-control" name="username" value="{{ $data->user->username }}">
                                                                                @error('username')
                                                                                    <span style="color: red; font-size: 12px;">{{ $message }}</span>  
                                                                                @enderror
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label class="control-label mb-10">Konfirmasi Password</label>
                                                                                <input type="password" class="form-control" name="password">
                                                                                @error('password')
                                                                                    <span style="color: red; font-size: 12px;">{{ $message }}</span>  
                                                                                @enderror
                                                                            </div>

                                                                            <div class="form-actions mt-10">			
                                                                                <button type="submit" class="btn btn-primary mr-10 mb-30">Update Username</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div  id="edit_password" class="tab-pane fade" role="tabpanel">
                                            <!-- Row -->
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="">
                                                        <div class="panel-wrapper collapse in">
                                                            <div class="panel-body pa-0">
                                                                <div class="col-sm-12 col-xs-12">
                                                                    <div class="form-wrap">
                                                                        <form action="{{ route('user.profile.edit.password', $data->user_id) }}" method="POST">
                                                                            @csrf
                                                                            @method('PUT')

                                                                            <div class="form-group">
                                                                                <label class="control-label mb-10">Password Lama</label>
                                                                                <input type="password" class="form-control" name="password_lama">
                                                                                @error('password_lama')
                                                                                    <span style="color: red; font-size: 12px;">{{ $message }}</span>  
                                                                                @enderror
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label class="control-label mb-10">Password Baru</label>
                                                                                <input type="password" class="form-control" name="password_baru">
                                                                                @error('password_baru')
                                                                                    <span style="color: red; font-size: 12px;">{{ $message }}</span>  
                                                                                @enderror
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label class="control-label mb-10">Konfirmasi Password Baru</label>
                                                                                <input type="password" class="form-control" name="konfirmasi_password_baru">
                                                                                @error('konfirmasi_password_baru')
                                                                                    <span style="color: red; font-size: 12px;">{{ $message }}</span>  
                                                                                @enderror
                                                                            </div>

                                                                            <div class="form-actions mt-10">			
                                                                                <button type="submit" class="btn btn-primary mr-10 mb-30">Update Password</button>
                                                                            </div>
                                                                        </form>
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
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>	
    <!-- /Row -->
</div>
@endsection