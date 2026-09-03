@extends('Admin.Layout.index')
@section('title', 'Edit Keahlian')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('keahlian') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updatekeahlian', $keahlians->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Nama Keahlian</label>
                    <input type="text" class="form-control" placeholder="Masukkan Nama Keahlian" name="nama_keahlian" value="{{ $keahlians->nama_keahlian }}">
                    @error('nama_keahlian')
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
                    <label class="form-control-label">Number</label>
                    <input type="text" class="form-control" placeholder="Masukkan Number" name="number_keahlian" value="{{ $keahlians->number_keahlian }}">
                    @error('number_keahlian')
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
                    <label class="form-control-label">Foto Keahlian</label>
                    <input type="file" class="form-control" placeholder="Upload Foto" name="foto_keahlian">
                    @error('foto_keahlian')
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
                    <label class="form-control-label">Foto Lama</label><br>
                    <img src="{{ asset('') }}assets/foto/{{ $keahlians->foto_keahlian }}" width="100px" height="100px">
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
