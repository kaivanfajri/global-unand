@extends('Admin.Layout.index')
@section('title', 'Edit Setting')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('setting') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updatesetting', $settings->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Logo</label><br>
                    <img src="{{ asset('images/'. $settings->logo) }}" width="15%" alt="" class="mb-2">
                    <div class="col-md-6">
                        <input class="form-control" name="logo" value="{{ $settings->logo }}" type="file">
                    </div>
                    @error('logo')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>


              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Logo (Opsional)</label><br>
                    <img src="{{ asset('images/'. $settings->logo2) }}" width="15%" alt="" class="mb-2">
                    <div class="col-md-6">
                        <input class="form-control" name="logo2" value="{{ $settings->logo2 }}" type="file">
                    </div>
                    @error('logo2')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>


              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Alamat</label>
                    <input class="form-control" name="alamat" placeholder="Masukkan Alamat" value="{{ $settings->alamat }}">
                    @error('alamat')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Maps</label>
                    <textarea class="form-control" name="maps" id="" cols="30" rows="10">{{ $settings->maps }}</textarea>
                    @error('maps')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Phone</label>
                    <input class="form-control" name="phone" placeholder="Masukkan Phone" value="{{ $settings->phone }}">
                    @error('phone')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Email</label>
                    <input class="form-control" name="email" placeholder="Masukkan Email" value="{{ $settings->email }}">
                    @error('email')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Instagram</label>
                    <input class="form-control" name="instagram" placeholder="Masukkan Instagram" value="{{ $settings->instagram }}">
                    @error('instagram')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Facebook</label>
                    <input class="form-control" name="facebook" placeholder="Masukkan Facebook" value="{{ $settings->facebook }}">
                    @error('facebook')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Whatshapp <span style="color: red">*Awali dengan 62 (contoh : 628123456)</span></label>
                    <input class="form-control" name="whatsapp" placeholder="Masukkan Whatshapp" value="{{ $settings->whatsapp }}">
                    @error('whatsapp')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Youtube</label>
                    <input class="form-control" name="youtube" placeholder="Masukkan Youtube" value="{{ $settings->youtube }}">
                    @error('youtube')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="d-flex gap-2 align-items-start">
                <input type="submit" class="btn btn-primary btn-sm submit" value="Simpan">
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection
