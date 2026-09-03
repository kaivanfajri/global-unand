@extends('admin.layout.index')
@section('title','User')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Edit User</p>

            </div>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('userupdate',$user->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Nama</label>
                          <input class="form-control @error('name') is-invalid @enderror" value="{{ $user->name }}" name="name" type="text" placeholder="name">
                          <div class="invalid-feedback">
                              @error('name')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">Email</label>
                          <input class="form-control @error('email') is-invalid @enderror" value="{{ $user->email }}" name="email" type="email" placeholder="Email">
                          <div class="invalid-feedback">
                              @error('email')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="example-text-input" class="form-control-label ">password</label>
                          <input class="form-control @error('password') is-invalid @enderror" value="" name="password" type="password" placeholder="password">
                          <div class="invalid-feedback">
                              @error('password')
                                  {{ $message }}
                              @enderror
                          </div>
                      </div>
                      </div>
                </div>
                <a href="{{ route('user') }}" class="btn btn-dark btn-sm ms-auto ">Kembali</a>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
