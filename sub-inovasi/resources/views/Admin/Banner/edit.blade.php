@extends('Admin.Layout.index')
@section('title', 'Edit Banner')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('banner') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updatebanner', $banners->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Image</label>
                    <input type="file" class="form-control" placeholder="Upload Foto" name="image" value="{{ $banners->image }}">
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
                    <label class="form-control-label">Image Lama</label><br>
                    <img src="{{ url('assets/foto/', $banners->image) }}" width="200px">
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" id="ckeditor" cols="30" rows="10">{{ $banners->deskripsi }}</textarea>
                    @error('deskripsi')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-control-label">Button Url</label>
                    <input type="text" class="form-control" placeholder="Masukkan Button Url" name="button_url" value="{{ $banners->button_url }}">
                    @error('button_url')
                    <div class="invalid-feedback d-block">
                      {{$message}}
                    </div>
                    @enderror
                  </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label">Button Text</label>
                      <input type="text" class="form-control" placeholder="Masukkan Button Text" name="button_text" value="{{ $banners->button_text }}">
                      @error('button_text')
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
