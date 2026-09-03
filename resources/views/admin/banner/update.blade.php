@extends('admin.layout.index')
@section('title','Banner')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Edit Banner</p>

            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('bannerupdate',$banner->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="example-text-input" class="form-control-label ">Button URL</label>
                        <input class="form-control @error('button_url') is-invalid @enderror" name="button_url" type="text" placeholder="Button URL" value="{{ $banner->button_url }}">
                        <div class="invalid-feedback">
                            @error('button_url')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Button TEXT</label>
                          <input class="form-control @error('button_text') is-invalid @enderror" name="button_text" type="text" placeholder="Button TEXT" value="{{ $banner->button_url }}">
                          <div class="invalid-feedback">
                              @error('button_text')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                    <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label">Image</label>
                          <input class="form-control name="image" type="file" value="">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label">Deskripsi</label>
                          <textarea id="ckeditor" class="form-control ckeditor @error('deskripsi') is-invalid @enderror" name="deskripsi" id="" cols="30" rows="5" placeholder="Deskripsi Banner">{{ $banner->deskripsi }}</textarea>
                          <div class="invalid-feedback">
                            @error('deskripsi')
                                {{ $message }}
                            @enderror
                        </div>
                        </div>
                      </div>
                </div>
                <a href="{{ route('banner') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
