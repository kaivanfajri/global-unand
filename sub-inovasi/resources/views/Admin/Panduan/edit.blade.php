@extends('Admin.Layout.index')
@section('title', 'Edit Panduan')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('panduan') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('updatepanduan', $panduans->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Nama Panduan</label>
                    <input type="text" class="form-control" placeholder="Masukkan Nama Panduan" name="nama_panduan" value="{{ $panduans->nama_panduan }}">
                    @error('nama_panduan')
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
                    <label class="form-control-label">File Panduan</label>
                    <input type="file" class="form-control" placeholder="Upload File Panduan" name="file_panduan" value="{{ $panduans->file_panduan }}">
                    @error('file_panduan')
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
                    <label class="form-control-label">File Panduan</label><br>
                    <a href="{{ asset('') }}../assets/foto/{{ $panduans->file_panduan }}" target="_blank"><img src="{{ asset('assets/img/pdf.PNG') }}" width="50px" height="50px"></a>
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
