@extends('Admin.Layout.index')
@section('title', 'Detail Produk')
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
          <div class="card-body pt-4 p-3">
            <ul class="list-group">
                <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                    <div class="d-flex flex-column">
                    <h6 class="mb-3 text-sm">{{ $produks->nama_produk }} - {{ $produks->nama_kategori }}</h6>
                    <span class="mb-2 text-xs">View Produk: <span class="text-dark ms-sm-2 font-weight-bold ms-sm-2">{{ $produks->view_produk }} View</span></span>
                    </div>
                    <div class="ms-auto text-end">
                        @foreach ($produkimages as $data)
                            <img src="{{ asset('') }}assets/foto/{{ $data->image }}" width="100px" height="100px">
                        @endforeach
                    </div>
                </li>

                <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                    <div class="d-flex flex-column">
                    <h6 class="mb-3 text-sm">Foto Produk {{ $produks->nama_produk }} Lainnya</h6>
                    <span class="mb-2 text-xs">
                    @foreach ($produkimages1 as $data)
                        <img src="{{ asset('') }}assets/foto/{{ $data->image }}" width="100px" height="100px">
                    @endforeach</span>
                    </div>
                </li>

                <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                    <div class="d-flex flex-column">
                    <h6 class="mb-3 text-sm">Konten Produk</h6>
                    <span class="mb-2 text-xs">{!! $produks->konten_produk !!}<span class="text-dark font-weight-bold ms-sm-2"></span></span>
                    </div>
                </li>
            </ul>

            {{-- <form action="mailto:budi@gmail.com?subject=Mau%20Beli" method="post" enctype="text/plain" target="_blank">
                <input type="hidden" value="{{ $produks->nama_produk }}" name="Nama Produk">
                <input type="hidden" value="{!! $produks->nama_kategori !!}" name="Nama Kategori">
                <button type="submit" class="btn btn-primary">Hubungi Kami</button>
            </form> --}}

          </div>
        </div>
      </div>
    </div>
  </div>




@endsection

