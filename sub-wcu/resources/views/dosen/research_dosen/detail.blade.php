@extends('dosen.layout.template')


@section('title')
UNAND Research & Result
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Master Research & Result </li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Master Research & Result</h6>
@endsection

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header pb-0" style="text-align: center">
          <div class="d-flex align-items-center">
            <p class="mb-0">Detail Research & Result</p>
          </div>
        </div>
        <div class="card-body">
          <ul class="list-group">
              <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">
                <div class="d-flex flex-column">
                  <h6 class="mb-2 fs-4">{{ $research->title }}</h6>
                  <div style="display: flex;">
                      <div class="text-sm mb-4" style="display: flex; align-items: center; ">
                        <i class="fa far fa-clock" style="margin-right: 5px;"></i>
                        <span>{{ date('d F Y ', strtotime($research->tanggal)) }}</span>
                      </div>
                  </div>
                  <img class="border-radius-md"  width="40%" src="{{asset('/')}}gambar/research/{{$research->gambar}}" alt="">
                  <span class=" mb-2 text-xs mt-3">{!! $research->content !!}</span>
                </div>
              </li>
          </ul>
          <a href="{{ route('dosen_research') }}" class="btn btn-dark btn-sm ms-auto mt-2">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>





@endsection

