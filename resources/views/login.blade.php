<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="favicon.ico">
	  <link rel="icon"  href="{{ asset('img/logo-pemko.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('login/fonts/icomoon/style.css')}}">

    <link rel="stylesheet" href="{{ asset('login/css/owl.carousel.min.css')}}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('login/css/bootstrap.min.css') }}">
    
    <!-- Style -->
    <link rel="stylesheet" href="{{ asset('login/css/style.css') }}">

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    <title>Login | Satu Data</title>
    
    @toastr_css

  </head>
  <body>
  

  
  <div class="content">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <img src="{{ asset('login/images/undraw_remotely_2j6y.svg') }}" alt="Image" class="img-fluid">
        </div>
        <div class="col-md-6 contents">
          <div class="row justify-content-center">
            <div class="col-md-8">
              <div class="mb-4">
              <h3>Login</h3>
              {{-- <p class="mb-4">Lorem ipsum dolor sit amet elit. Sapiente sit aut eos consectetur adipisicing.</p> --}}
            </div>
            <form action="{{ route('ceklogin') }}" method="POST">
              @csrf
              <div class="form-group first mb-2">
                <label for="username">Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>

              <div class="form-group last mb-2">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password">
              </div>

              <div style="text-align: center;">
                <div class="cf-turnstile"
                    data-sitekey="{{ config('services.cloudflare.turnstile.site_key') }}"
                    data-callback="onTurnstileSuccess">
                </div>
              </div>

              <input type="submit" value="Login" class="btn btn-block btn-primary">
              <input type="button" value="Dashboard" class="btn btn-block btn-info" onclick="window.location.replace('/')">

            </form>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>

  
    <script src="{{ asset('login/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('login/js/popper.min.js') }}"></script>
    <script src="{{ asset('login/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('login/js/main.js') }}"></script>

    @toastr_js
		@toastr_render
  
  </body>
</html>