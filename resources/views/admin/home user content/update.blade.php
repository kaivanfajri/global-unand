@extends('admin.layout.index')
@section('title','Home User Content ')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Edit Content</p>

            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('home_content_update',$content->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label">Konten</label>
                          <textarea id="summernote" class="form-control summernote @error('content') is-invalid @enderror" name="content" id="" cols="30" rows="5" placeholder=""> {{ $content->content }}</textarea>
                          <div class="invalid-feedback">
                            @error('content')
                                {{ $message }}
                            @enderror
                        </div>
                        </div>
                      </div>
                    </div>
                    <a href="{{ route('home_content') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
