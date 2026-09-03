@extends('Admin.Layout.index')
@section('title', 'Edit About')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('about') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updateabout', $abouts->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Image</label>
                    <input type="file" class="form-control" placeholder="Upload Foto" name="image">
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
                    <img src="{{ asset('') }}assets/foto/{{ $abouts->image }}" width="200px">
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Konten 1</label>
                    <textarea class="form-control" name="konten_1" id="ckeditor" cols="30" rows="10">{{ $abouts->konten_1 }}</textarea>
                    @error('konten_1')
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
                    <label class="form-control-label">Benefit</label>
                    <textarea class="form-control" name="benefit" id="ckeditor1" cols="30" rows="10">{{ $abouts->benefit }}</textarea>
                    @error('benefit')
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
                    <label class="form-control-label">Benefit 1</label>
                    <textarea class="form-control" name="benefit_1" id="ckeditor2" cols="30" rows="10">{{ $abouts->benefit_1 }}</textarea>
                    @error('benefit_1')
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
                    <label class="form-control-label">Benefit 2</label>
                    <textarea class="form-control" name="benefit_2" id="ckeditor3" cols="30" rows="10">{{ $abouts->benefit_2 }}</textarea>
                    @error('benefit_2')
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
                    <label class="form-control-label">Benefit 3</label>
                    <textarea class="form-control" name="benefit_3" id="ckeditor4" cols="30" rows="10">{{ $abouts->benefit_3 }}</textarea>
                    @error('benefit_3')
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
                    <label class="form-control-label">Konten 2</label>
                    <textarea class="form-control" name="konten_2" id="ckeditor5" cols="30" rows="10">{{ $abouts->konten_2 }}</textarea>
                    @error('konten_2')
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
                    <label class="form-control-label">Konten 3</label>
                    <textarea class="form-control" name="konten_3" id="ckeditor6" cols="30" rows="10">{{ $abouts->konten_3 }}</textarea>
                    @error('konten_3')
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
