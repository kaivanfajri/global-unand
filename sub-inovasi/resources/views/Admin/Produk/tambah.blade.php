@extends('Admin.Layout.index')
@section('title', 'Tambah Produk')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('produk') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form action="{{ route('insertproduk') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-control-label">Nama Kategori</label>
                    <select class="form-control select2" name="kategori_id">
                        @foreach ($kategoris as $data)
                        <option value="{{ $data->id }}">
                            {{ $data->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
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
                    <label class="form-control-label">Nama Produk</label>
                    <input class="form-control" name="nama_produk" placeholder="Masukkan Nama Produk" value="{{ old('nama_produk') }}">
                    @error('nama_produk')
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
                    <label class="form-control-label">Konten Produk</label>
                    <textarea class="form-control" name="konten_produk" id="ckeditor" cols="30" rows="10">{{ old('konten_produk') }}</textarea>
                    @error('konten_produk')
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
                    <label class="form-control-label">Video Produk</label>
                    <input class="form-control" type="text" name="video_produk" placeholder="Masukkan Url Video Produk" value="{{ old('video_produk') }}">
                    @error('video_produk')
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
                    <label class="form-control-label">Spesifikasi Teknis Produk</label>
                    <input class="form-control" type="file" name="file_produk" placeholder="Masukkan Spesifikasi Teknis Produk" value="{{ old('file_produk') }}">
                    @error('file_produk')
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
