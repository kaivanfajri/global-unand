@extends('admin.layout.index')
@section('title','Download')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Download</p>
              <a href="{{ route('downloadtambah') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Title</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Url</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                      </tr>
                    </thead>
                   <tbody>
                    @php
                        $no =1;
                    @endphp
                    @foreach ( $download as $data )
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $data->title }}</td>
                        <td>{{ $data->url}} </td>

                        <td class="text-center">
                           <a href="{{ route('downloadedit',$data->download_id)}}"  class="btn btn-link text-success text-gradient px-1 mb-0" ><i class="fa fa-edit me-2 "></i></a>
                    {{-- <a href="{{ route('downloadedit',$data->id) }}" class="btn btn-link text-primary text-gradient px-1 mb-0" ><i class="fas fa-pencil-alt text-dark me-2"></i></a> --}}
                            <a href="{{ route('downloaddelete',$data->download_id) }}" onclick="return confirm('Yakin Menghapus Data?')" class="btn btn-link text-danger text-gradient px-1 mb-0" ><i class="far fa-trash-alt me-2"></i></a>

                        </td>
                    </tr>
                    @endforeach
                   </tbody>
                  </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection
