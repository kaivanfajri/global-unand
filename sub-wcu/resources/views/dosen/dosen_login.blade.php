<!--
=========================================================
* Argon Dashboard 2 - v2.0.4
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard
* Copyright 2022 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{asset('/')}}assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="{{asset('/')}}assets/img/favicon.png">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>
    Login-Dosen
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{asset('/')}}assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="{{asset('/')}}assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/fe50e8071b.js" crossorigin="anonymous"></script>
  <script src="https://kit.fontawesome.com/fe50e8071b.js" crossorigin="anonymous"></script>
  <link href="{{asset('/')}}assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="{{asset('/')}}assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
</head>

<body class="">
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <!-- Navbar -->

        <!-- End Navbar -->
      </div>
    </div>
  </div>
  <main class="main-content  mt-0">
    <section>
      <div class="page-header min-vh-100">
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
              <div class="card card-plain">
                <div class="card-header pb-0 text-start">
                  <img src="{{asset('/')}}images/unand.png" width="30%" class="absolute block -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 object-fit bg-fit">
                  <h4 class="font-weight-bolder">Dosen - Sign In</h4>
                  <p class="mb-0">Enter your NIDN and password to sign in</p>
                </div>
                <div class="card-body">
                  <form role="form" class="frm-single" method="post" action="{{ route('dosenlogin.post') }}">
                    @csrf
                    <div class="mb-3">
                      <input type="text" id="nidn" name="nidn" placeholder="NIDN" aria-label="NIDN" value="{{ old('nidn') }}"
                      @class([
                        'form-control',
                        'form-control-lg',
                        'border-danger' => $errors->has('nidn') ?? false
                      ])>
                      <span class="text-danger">{{ $errors->first('nidn') }}</span>
                    </div>

                    <div class="mb-3">
                      <input type="password" id="password" name="password" placeholder="Password" aria-label="Password"
                      @class([
                        'form-control',
                        'form-control-lg',
                        'border-danger' => $errors->has('password') ?? false
                      ])>
                      <span class="text-danger">{{ $errors->first('password') }}</span>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-lg btn-success btn-lg w-100 mt-4 mb-0">Sign in</button>
                    </div>
                    <p class="mt-3">Don't have account yet? <a href="{{ route('register') }}" class="fw-bold ">Sign up</a></p>
                  </form>
                </div>

              </div>
            </div>
            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
              <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden" style="background-image: url('{{asset('/')}}assets/img/login.jpg');
              background-size: cover;">
              <span class="mask bg-gradient-success opacity-0"></span>
                <!-- <h4 class="mt-5 text-white font-weight-bolder position-relative">"Attention is the new currency"</h4>
                  <p class="text-white position-relative">The more effortless the writing looks, the more effort the writer actually put into the process.</p> -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
    <!--   Core JS Files   -->
    <script src="{{asset('/')}}assets/js/core/popper.min.js"></script>
    <script src="{{asset('/')}}assets/js/core/bootstrap.min.js"></script>
    <script src="{{asset('/')}}assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="{{asset('/')}}assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script>
      var win = navigator.platform.indexOf('Win') > -1;
      if (win && document.querySelector('#sidenav-scrollbar')) {
        var options = {
          damping: '0.5'
        }
        Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
      }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{asset('/')}}assets/js/argon-dashboard.min.js?v=2.0.4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.9/dist/sweetalert2.all.min.js"></script>


    <script>
        @if(session('pesan'))
                Swal.fire({
                    title: 'Success!',
                    text: '{{ session('pesan') }}',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
        @endif

        @if(session('verifikasi'))
                Swal.fire({
                    title: 'Ooops!',
                    text: '{{ session('verifikasi') }}',
                    icon: 'info',
                    confirmButtonText: 'OK'
                });
        @endif

        @if(session('gagal_login'))
                Swal.fire({
                    title: 'Tidak bisa Login!',
                    text: '{{ session('gagal_login') }}',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
        @endif

        @if(session('login_dulu'))
                Swal.fire({
                    title: 'Ooopss!',
                    text: '{{ session('login_dulu') }}',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
        @endif



    </script>


    </body>
  </html>
