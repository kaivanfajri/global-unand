@extends('Admin.Layout.index')
@section('title', 'Berita')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <h6>Data @yield('title')
                <a class="btn btn-outline-primary btn-sm mb-0 float-end" href="{{ route('tambahberita') }}"><i class="fas fa-plus"></i> Tambah Data</a>
            </h6>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-3">
                <div class="containers mt-4">
                    <table id="example" class="table align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">No</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Judul Berita</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tgl Berita</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Foto</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php
                              $no = 1;
                          @endphp
                          @foreach ($beritas as $data)
                          <tr class="text-xs font-weight-bold mb-0">
                            <td>{{ $no++ }}</td>
                            <td>{{ ucwords(strtolower($data->title)) }}</td>
                            <td>{{ date('d-m-Y', strtotime( $data->tglberita )) }}</td>
                            <td><img src="{{ asset('') }}assets/foto/{{ $data->thumbnail }}" width="50px" height="50px"></td>
                            <td>
                                <a class="btn btn-link text-warning text-xs px-3" href="{{ route('detailberita', $data->slug) }}"><i class="fas fa-eye"></i></a>
                                <a class="btn btn-link text-dark text-xs px-3" href="{{ route('editberita', $data->id) }}"><i class="fas fa-pencil-alt text-dark "></i></a>
                                <a class="btn btn-link text-danger text-xs px-3" href="{{ route('deleteberita', $data->id) }}" onclick="return confirm('Apakah anda Yakin Hapus ?');"><i class="far fa-trash-alt "></i></a>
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
