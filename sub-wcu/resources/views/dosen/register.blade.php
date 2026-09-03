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
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>
    Register-Dosen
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
  {{-- search select option--}}
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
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
            <div class="col-xl-5 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
              <div class="card card-plain">
                <div class="card-header pb-0 text-start">
                  <img src="{{asset('/')}}images/unand.png" width="30%" class="absolute block -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 object-fit bg-fit">
                  <h4 class="font-weight-bolder">Dosen - Register</h4>
                  {{-- <p class="mb-0">Enter your NIDN and password to sign in</p> --}}
                </div>
                <div class="card-body">

                  <form role="form" class="frm-single" method="post" action="{{ route('dosenregister') }}" enctype="multipart/form-data">
                    @csrf
                    {{-- foto --}}
                    <div class="mb-3">
                        {{-- <label class="form-label fs-6">Foto</label> --}}
                        <div class="d-flex align-items-center">
                          <div class="flex-shrink-0">
                            <img id="preview_img" class="rounded-circle" style="height: 64px; width: 64px; object-fit: cover;" src="https://i.pinimg.com/736x/0d/64/98/0d64989794b1a4c9d89bff571d3d5842.jpg" alt="Current profile photo" />
                          </div>
                          <div class="ms-3">
                            <label class="form-label">
                              <span class="visually-hidden">Choose profile photo</span>
                              <input type="file" name="foto" onchange="loadFile(event)" class="form-control"  />
                              @error('foto')
                              <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                                  {{$message}}
                              </div>
                              @enderror
                            </label>
                          </div>
                        </div>
                      </div>


                    {{-- NIDN --}}
                    <div class="mb-3">
                      <input type="text" id="nidn" name="nidn" placeholder="NIDN" aria-label="NIDN" value="{{ old('nidn') }}"
                      @class([
                        'form-control',
                        'form-control-lg',
                        'border-danger' => $errors->has('nidn') ?? false
                      ])>
                      <span class="text-danger">{{ $errors->first('nidn') }}</span>
                    </div>
                    {{-- Nama Lengkap --}}
                    <div class="mb-3">
                      <input type="text" id="nama" name="nama" placeholder="Nama Lengkap" aria-label="Nama" value="{{ old('nama') }}"
                      @class([
                        'form-control',
                        'form-control-lg',
                        'border-danger' => $errors->has('nama') ?? false
                      ])>
                      <span class="text-danger">{{ $errors->first('nama') }}</span>
                    </div>
                    {{-- Fakultas --}}
                    <div class="mb-3">
                        <select class="form-select select2 form-control" aria-label="Default select example" name="id_fakultas" id="fakultas">
                            <option value="" selected disabled>Pilih Fakultas</option>
                            @foreach ($fakultas as $data)
                                <option value="{{$data->id}}">{{$data->nama_fakultas}}</option>
                            @endforeach
                        </select>

                      @error('id_fakultas')
                      <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                          {{$message}}
                      </div>
                      @enderror
                    </div>

                    {{-- Jurusan --}}
                    <div class="mb-3">
                        <select class="form-select select2" aria-label="Default select example" name="id_jurusan" id="jurusan">
                            <option value="" selected disabled>Pilih Jurusan</option>
                            {{-- @foreach ($jurusan as $jurus)
                            <option value="{{$jurus->id}}">{{$jurus->nama_jurusan}}</option>
                            @endforeach --}}
                        </select>
                      @error('id_jurusan')
                      <div class="text-danger fw-bold ml-1" style="font-size: 13px">
                          {{$message}}
                      </div>
                      @enderror
                    </div>
                    {{-- Email --}}
                    <div class="mb-3">
                      <input type="email" id="email" name="email" placeholder="Email" aria-label="Email" value="{{ old('email') }}"
                      @class([
                        'form-control',
                        'form-control-lg',
                        'border-danger' => $errors->has('email') ?? false
                      ])>
                      <span class="text-danger">{{ $errors->first('email') }}</span>
                    </div>
                    {{-- Password --}}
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
                      <button type="submit" class="btn btn-lg btn-success btn-lg w-100 mt-4 mb-0">Sign Up</button>
                    </div>
                    <p class="mt-3">Already have account? <a href="{{ route('login_dosen') }}" class="fw-bold ">Sign In</a></p>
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

    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

       {{-- dropdown onchange --}}
       <script>
            $(document).ready(function() {
            $('#fakultas').on('change', function() {
                var id_fakultas = $(this).val();
                const jurusan = $('#jurusan');
                $('#jurusan').empty();
                // console.log(id_fakultas);
                jurusan.append('<option value="" selected disabled>Pilih Jurusan</option>');
                    $.ajax({
                        url: '/sub-wcu/dosen/jurusan/' + id_fakultas,
                        type: 'GET',
                        data: {
                            '_token': '{{ csrf_token() }}'
                        },
                        dataType: 'json',
                        success: function(data) {
                            // console.log(data);
                            $.each(data, function(i, item){
                                jurusan.append(`<option value='${item.id}'>${item.nama_jurusan}</option>`);
                            })
                        }
                    });
            });
            });
        </script>

        {{-- preview foto --}}
        <script>
            function loadFile(event) {
              const output = document.getElementById('preview_img');
              if (event.target.files && event.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                  output.src = e.target.result;
                }
                reader.readAsDataURL(event.target.files[0]);
              }
            }
        </script>


        {{-- search select option --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.select2').select2({
                    allowClear: true // Opsi untuk menghapus pilihan
                });
            });
        </script>


</body>

  </html>
