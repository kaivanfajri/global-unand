@extends('Admin.Layout.index')
@section('title', 'Edit Masa Depan')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('masadepan') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updatemasadepan', $masadepans->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              {{-- <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Judul</label>
                    <input type="text" class="form-control" placeholder="Masukkan Judul" name="title" value="{{ $masadepans->title }}">
                    @error('title')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div> --}}

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Konten</label>
                    <textarea name="konten" class="form-control" cols="30" rows="10">{{ $masadepans->konten }}</textarea>
                    @error('konten')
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
                    <label class="form-control-label">Foto</label>
                    <input type="file" class="form-control" placeholder="Upload Foto" name="image" value="{{ $masadepans->image }}">
                    @error('image')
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
                    <img src="{{ asset('') }}assets/foto/{{ $masadepans->image }}" width="50px" height="50px">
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
