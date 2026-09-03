@extends('Admin.Layout.index')
@section('title', 'Detail Berita')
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
                    <div class="d-flex flex-column">
                    <h6 class="mb-3 text-sm">{{ ucwords(strtolower($beritas->title)) }}</h6>
                    <span class="mb-2 text-xs">View Berita: <span class="text-dark ms-sm-2 font-weight-bold ms-sm-2">{{ $beritas->view_berita }} View</span></span>
                    <span class="mb-2 text-xs">Tgl Berita: <span class="text-dark ms-sm-2 font-weight-bold ms-sm-2">{{ date('d-m-Y', strtotime($beritas->tglberita)) }}</span></span>
                    </div>
                    <div class="ms-auto text-end">
                        <img src="{{ asset('') }}assets/foto/{{ $beritas->thumbnail }}" width="200px">
                    </div>
                </li>

                <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                    <div class="d-flex flex-column">
                      <h6 class="mb-3 text-sm">Konten Berita</h6>
                      <span class="mb-2 text-xs">{!! $beritas->konten !!}<span class="text-dark font-weight-bold ms-sm-2"></span></span>
                      @if ($beritas->video == NULL)
                      @else
                      <h6 class="mb-3 text-sm">Video Berita</h6>
                      <iframe style="width: 100%; height:300px;" src="{{ $beritas->video }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                      @endif
                    </div>
                </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection
