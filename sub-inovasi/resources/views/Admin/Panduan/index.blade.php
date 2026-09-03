@extends('Admin.Layout.index')
@section('title', 'Panduan')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <h6>Data @yield('title')
                <a class="btn btn-outline-primary btn-sm mb-0 float-end" href="{{ route('tambahpanduan') }}"><i class="fas fa-plus"></i> Tambah Data</a>
            </h6>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
                <div class="container mt-4">
                    <table id="example" class="table align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">No</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nama Panduan</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">File Panduan</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php
                              $no = 1;
                          @endphp
                          @foreach ($panduans as $data)
                          <tr class="text-xs font-weight-bold mb-0">
                            <td>{{ $no++ }}</td>
                            <td>{{ $data->nama_panduan }}</td>
                            <td>
                              <a href="{{ asset('') }}../assets/foto/{{ $data->file_panduan }}" target="_blank"><img src="{{ asset('assets/img/pdf.PNG')}}" width="50px" height="50px"></a>
                            </td>
                            <td>
                          		<a class="btn btn-link text-warning text-xs px-3" href="{{ asset('') }}../assets/foto/{{ $data->file_panduan }}" target="_blank"><i class="fas fa-eye"></i></a>
                                <a class="btn btn-link text-dark text-xs px-3" href="{{ route('editpanduan', $data->id) }}"><i class="fas fa-pencil-alt text-dark "></i></a>
                                <a class="btn btn-link text-danger text-xs px-3" onclick="return confirm('Apakah anda Yakin Hapus ?');" href="{{ route('deletepanduan', $data->id) }}"><i class="far fa-trash-alt "></i></a>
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
