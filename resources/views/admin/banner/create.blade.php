@extends('admin.layout.index')
@section('title','Banner')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Tambah Banner</p>

            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('bannerinsert') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="example-text-input" class="form-control-label ">Button URL</label>
                        <input class="form-control @error('button_url') is-invalid @enderror" name="button_url" type="text" placeholder="Button URL" value="{{ old('button_url') }}">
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
                          <input class="form-control @error('button_text') is-invalid @enderror" name="button_text" type="text" placeholder="Button TEXT" value="{{ old('button_text') }}">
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
                          <input class="form-control" name="image" type="file" value="{{ old('image') }}">
                          {{-- <div class="invalid-feedback" >
                            @error('image')
                                {{ $message }}
                            @enderror
                        </div> --}}
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label">Deskripsi</label>
                          <textarea id="ckeditor" class="form-control ckeditor" name="deskripsi" id="" cols="30" rows="5" placeholder="Deskripsi Banner">{{ old('deskripsi') }}</textarea>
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
