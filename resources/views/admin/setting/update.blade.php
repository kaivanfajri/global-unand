@extends('admin.layout.index')
@section('title','Setting')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Edit Setting</p>

            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('settingupdate',$setting->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                            <label for="example-text-input" class="form-control-label ">Logo Unand</label> <br>
                            <img src="{{ asset('images/' . $setting->logo) }}" alt="" width="10%" class="mb-2">
                            <div class="col-md-6">
                                <input class="form-control" value="{{ $setting->logo }}" name="logo" type="file" >
                            </div>
                            <div class="invalid-feedback">
                                @error('logo')
                                    {{ $message }}
                                @enderror
                            </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                            <label for="example-text-input" class="form-control-label ">Logo Tambahan (Opsional)</label> <br>
                            <img src="{{ asset('images/'. $setting->logo2) }}" alt="logo opsional" width="10%" class="mb-2">
                            <div class="col-md-6">
                            <input class="form-control" value="{{ $setting->logo2 }}" name="logo2" type="file" >
                            </div>
                            <div class="invalid-feedback">
                                {{-- @error('logo2')
                                    {{ $message }}
                                @enderror --}}
                            </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Alamat</label>
                          <input class="form-control @error('alamat') is-invalid @enderror" value="{{ $setting->alamat }}" name="alamat" type="text" placeholder="Alamat">
                          <div class="invalid-feedback">
                              @error('alamat')
                                  {{ $message }}
                              @enderror
                        </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">map</label>
                          <input class="form-control @error('map') is-invalid @enderror" value="{{ $setting->map }}" name="map" type="text" placeholder="Map">
                          <div class="invalid-feedback">
                              @error('map')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Phone</label>
                          <input class="form-control @error('phone') is-invalid @enderror" value="{{ $setting->phone }}" name="phone" type="text" placeholder="phone">
                          <div class="invalid-feedback">
                              @error('phone')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Email</label>
                          <input class="form-control @error('email') is-invalid @enderror" value="{{ $setting->email }}" name="email" type="text" placeholder="Email">
                          <div class="invalid-feedback">
                              @error('email')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Instagram</label>
                          <input class="form-control @error('instagram') is-invalid @enderror" value="{{ $setting->instagram }}" name="instagram" type="text" placeholder="Instagram">
                          <div class="invalid-feedback">
                              @error('instagram')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Facebook</label>
                          <input class="form-control @error('facebook') is-invalid @enderror" value="{{ $setting->facebook }}" name="facebook" type="text" placeholder="Facebook">
                          <div class="invalid-feedback">
                              @error('facebook')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Whatsapp <span style="color: red">*Awali dengan 62 (contoh : 628123456)</span></label>
                          <input class="form-control @error('whatsapp') is-invalid @enderror" value="{{ $setting->whatsapp }}" name="whatsapp" type="text" placeholder="Whatsapp">
                          <div class="invalid-feedback">
                              @error('whatsapp')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Youtube</label>
                          <input class="form-control @error('youtube') is-invalid @enderror" value="{{ $setting->youtube }}" name="youtube" type="text" placeholder="Youtube">
                          <div class="invalid-feedback">
                              @error('youtube')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                </div>
                <a href="{{ route('setting') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
