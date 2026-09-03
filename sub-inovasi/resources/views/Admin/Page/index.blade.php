@extends('Admin.Layout.index')
@section('title', 'Page')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <h6>Data @yield('title')
                <a class="btn btn-outline-primary btn-sm mb-0 float-end" href="{{ route('tambahpage') }}"><i class="fas fa-plus"></i> Tambah Data</a>
            </h6>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-3">
                <div class="containers mt-4">
                    <table id="example" class="table align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">No</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Menu</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Title</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tanggal</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Thumbnail</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php
                              $no = 1;
                          @endphp
                          @foreach ($pages as $data)
                          <tr class="text-xs font-weight-bold mb-0">
                            <td>{{ $no++ }}</td>
                            <td>{{ $data->title_menu }}</td>
                            <td>{{ $data->title_page }}</td>
                            <td>{{ $data->tanggal }}</td>
                            <td><img src="{{ asset('') }}assets/foto/{{ $data->thumbnail }}" width="100px"></td>
                            <td>
                                <a class="btn btn-link text-dark text-xs px-3" href="{{ route('editpage', $data->id) }}"><i class="fas fa-pencil-alt text-dark "></i></a>
                                <a class="btn btn-link text-danger text-xs px-3" onclick="return confirm('Apakah anda Yakin Hapus ?');" href="{{ route('deletepage', $data->id) }}"><i class="far fa-trash-alt "></i></a>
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
