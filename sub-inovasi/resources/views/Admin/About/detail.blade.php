@extends('Admin.Layout.index')
@section('title', 'Detail About')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0">@yield('title')</p>
              <div class="d-flex gap-2 align-items-start">
                <a href="{{ route('berita') }}" class="btn btn-danger btn-sm">Kembali</a>
              </div>
            </div>
          </div>
          <div class="card-body pt-4 p-3">
            <ul class="list-group">
                <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                    <div class="d-flex flex-column text-xs">
                    <span class="mb-2 text-xs">{!! $abouts->konten_1 !!}<span class="text-dark ms-sm-2 font-weight-bold ms-sm-2"></span></span>
                    </div>
                    <div class="ms-auto text-end">
                        <img src="{{ asset('') }}assets/foto/{{ $abouts->image }}" width="100px">
                    </div>
                </li>

                <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                    <div class="d-flex flex-column">
                    <h6 class="mb-3 text-sm">Konten Berita</h6>
                    <span class="mb-2 text-xs">aassa<span class="text-dark font-weight-bold ms-sm-2"></span></span>
                    </div>
                </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection
