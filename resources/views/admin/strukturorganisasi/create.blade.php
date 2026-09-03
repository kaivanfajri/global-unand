@extends('admin.layout.index')
@section('title','Struktur Organisasi')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Tambah Struktur Organisai</p>

            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('strukturorganisasiinsert') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                      {{-- <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Nama</label>
                          <input class="form-control @error('nama') is-invalid @enderror" name="nama" type="text" placeholder="Nama">
                          <div class="invalid-feedback">
                              @error('nama')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Jabatan</label>
                          <input class="form-control @error('jabatan') is-invalid @enderror" name="jabatan" type="text" placeholder="Jabatan">
                          <div class="invalid-feedback">
                              @error('jabatan')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div> --}}
                      <div class="col-md-12 mb-4">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Image</label>
                          <input class="form-control @error('image') is-invalid @enderror" name="image" type="file" placeholder="Image">
                          <div class="invalid-feedback">
                              @error('image')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                </div>
                <a href="{{ route('strukturorganisasi') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
