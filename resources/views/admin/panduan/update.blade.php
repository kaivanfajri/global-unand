@extends('admin.layout.index')
@section('title','Panduan')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Edit Panduan</p>

            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('panduanupdate',$panduan->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="example-text-input" class="form-control-label ">Dokumenn</label>
                        <input class="form-control @error('panduan') is-invalid @enderror" value="{{ $panduan->panduan }}" name="panduan" type="file" placeholder="panduan">
                        <div class="invalid-feedback">
                            @error('panduan')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    </div>
                </div>
                <a href="{{ route('panduan') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
