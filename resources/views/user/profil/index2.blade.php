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

                                        {{-- <button class="btn btn-orange btn-block  btn-anim mt-15" data-toggle="modal" data-target="#myModal"><i class="fa fa-pencil"></i><span class="btn-text">edit profile</span></button>
                                        <button class="btn btn-orange btn-block  btn-anim mt-3"><i class="fa fa-pencil"></i><span class="btn-text">edit akun</span></button>
                                        <div id="myModal" class="modal fade in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                                        <h5 class="modal-title" id="myModalLabel">Edit Profile</h5>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- Row -->
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="">
                                                                    <div class="panel-wrapper collapse in">
                                                                        <div class="panel-body pa-0">
                                                                            <div class="col-sm-12 col-xs-12">
                                                                                <div class="form-wrap">
                                                                                    <form action="#">
                                                                                        <div class="form-body overflow-hide">
                                                                                            <div class="form-group">
                                                                                                <label class="control-label mb-10" for="exampleInputuname_1">Name</label>
                                                                                                <div class="input-group">
                                                                                                    <div class="input-group-addon"><i class="icon-user"></i></div>
                                                                                                    <input type="text" class="form-control" id="exampleInputuname_1" placeholder="willard bryant">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group">
                                                                                                <label class="control-label mb-10" for="exampleInputEmail_1">Email address</label>
                                                                                                <div class="input-group">
                                                                                                    <div class="input-group-addon"><i class="icon-envelope-open"></i></div>
                                                                                                    <input type="email" class="form-control" id="exampleInputEmail_1" placeholder="xyz@gmail.com">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group">
                                                                                                <label class="control-label mb-10" for="exampleInputContact_1">Contact number</label>
                                                                                                <div class="input-group">
                                                                                                    <div class="input-group-addon"><i class="icon-phone"></i></div>
                                                                                                    <input type="email" class="form-control" id="exampleInputContact_1" placeholder="+102 9388333">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group">
                                                                                                <label class="control-label mb-10" for="exampleInputpwd_1">Password</label>
                                                                                                <div class="input-group">
                                                                                                    <div class="input-group-addon"><i class="icon-lock"></i></div>
                                                                                                    <input type="password" class="form-control" id="exampleInputpwd_1" placeholder="Enter pwd" value="password">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group">
                                                                                                <label class="control-label mb-10">Gender</label>
                                                                                                <div>
                                                                                                    <div class="radio">
                                                                                                        <input type="radio" name="radio1" id="radio_1" value="option1" checked="">
                                                                                                        <label for="radio_1">
                                                                                                        M
                                                                                                        </label>
                                                                                                    </div>
                                                                                                    <div class="radio">
                                                                                                        <input type="radio" name="radio1" id="radio_2" value="option2">
                                                                                                        <label for="radio_2">
                                                                                                        F
                                                                                                        </label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group">
                                                                                                <label class="control-label mb-10">Country</label>
                                                                                                <select class="form-control" data-placeholder="Choose a Category" tabindex="1">
                                                                                                    <option value="Category 1">USA</option>
                                                                                                    <option value="Category 2">Austrailia</option>
                                                                                                    <option value="Category 3">India</option>
                                                                                                    <option value="Category 4">UK</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="form-actions mt-10">			
                                                                                            <button type="submit" class="btn btn-default mr-10 mb-30">Update profile</button>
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
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-orange waves-effect" data-dismiss="modal">Save</button>
                                                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                                <!-- /.modal-content -->
                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div> --}}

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