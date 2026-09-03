@extends('Admin.Layout.index')
@section('title', 'Edit Event')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('event') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updateevent', $events->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Judul Event</label>
                    <input type="text" class="form-control" placeholder="Masukkan Judul Event" name="title" value="{{ $events->title }}">
                    @error('title')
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
                    <label class="form-control-label">Konten</label>
                    <textarea name="konten" class="form-control" id="summernote" cols="30" rows="10">{{ $events->konten }}</textarea>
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
                    <label class="form-control-label">Tgl Event</label>
                    <input type="datetime-local" class="form-control" name="tgl" value="{{ $events->tgl }}">
                    @error('tgl')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              {{-- <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">URL Video</label>
                    <input type="text" class="form-control" name="video" value="{{ $events->video }}" placeholder="Massukan URL Video Youtube">
                    @error('video')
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
                    <label class="form-control-label">Foto</label>
                    <input type="file" class="form-control" placeholder="Upload Foto" name="thumbnail">
                    @error('thumbnail')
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
                    <label class="form-control-label">Foto</label><br>
                    <img src="{{ asset('') }}assets/foto/{{ $events->thumbnail }}" width="200px">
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
