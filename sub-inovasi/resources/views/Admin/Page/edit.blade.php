@extends('Admin.Layout.index')
@section('title', 'Edit Page')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('page') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updatepage', $pages->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Menu</label>
                    <select class="form-control select2" name="menu_id">
                        @foreach ($menus as $data)
                        <option value="{{ $data->id }}" {{ $data->id == $pages->menu_id ? 'selected' : '' }}>
                            {{ $data->title }}
                        </option>
                        @endforeach
                    </select>
                    @error('menu_id')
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
                    <label class="form-control-label">Title</label>
                    <input type="text" class="form-control" placeholder="Masukkan Title" name="title" value="{{ $pages->title_page }}">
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
                    <textarea name="konten" id="summernote" cols="30" rows="10" class="form-control">{{ $pages->konten }}</textarea>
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
                    <label class="form-control-label">Tanggal</label>
                    <input type="text" class="form-control" name="tanggal" value="{{ $pages->tanggal }}">
                    @error('tanggal')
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
                    <label class="form-control-label">Url Video</label>
                    <input type="text" class="form-control" name="video" value="{{ $pages->video }}" placeholder="Masukkan URL Video Youtube">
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
                    <label class="form-control-label">Thumbnail</label>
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
                    <label class="form-control-label">Thumbnail Lama</label><br>
                    <img src="{{ asset('') }}assets/foto/{{ $pages->thumbnail }}" width="200px">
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
