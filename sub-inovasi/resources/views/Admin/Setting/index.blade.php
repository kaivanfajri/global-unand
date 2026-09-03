@extends('Admin.Layout.index')
@section('title', 'Setting')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <h6>Data @yield('title')
                {{-- <a class="btn btn-outline-primary btn-sm mb-0 float-end" href="{{ route('tambahsetting') }}"><i class="fas fa-plus"></i> Tambah Data</a> --}}
            </h6>
          </div>
          <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-3">
                <div class="containers mt-4">
                    <table id="example" class="table align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">No</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Logo</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Logo Opsional</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Alamat</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Phone</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">email</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">instagram</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">facebook</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">whatshapp</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">youtube</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Maps</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php
                              $no = 1;
                          @endphp
                          @foreach ($settings as $data)
                          <tr class="text-xs font-weight-bold mb-0">
                            <td>{{ $no++ }}</td>
                            <td><img align="center" width="100%" src="{{ asset('images/'. $data->logo) }}" alt=""></td>
                            <td><img align="center" width="100%" src="{{ asset('images/'. $data->logo2) }}" alt=""></td>
                            <td>{{ $data->alamat }}</td>
                            <td>{{ $data->phone }}</td>
                            <td>{{ $data->email }}</td>
                            <td>{{ $data->instagram }}</td>
                            <td>{{ $data->facebook }}</td>
                            <td>{{ $data->whatsapp }}</td>
                            <td>{{ $data->youtube }}</td>
                            <td><iframe class="position-relative rounded w-100 h-100" src="{{ $data->maps }}" frameborder="0" style="min-height: 100px; border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe></td>
                            <td>
                                <a class="btn btn-link text-dark text-xs px-3" href="{{ route('editsetting', $data->id) }}"><i class="fas fa-pencil-alt text-dark"></i></a>
                                {{-- <a class="btn btn-link text-danger text-xs px-3" href="{{ route('deletesetting', $data->id) }}" onclick="return confirm('Apakah anda Yakin Hapus ?');"><i class="far fa-trash-alt"></i></a> --}}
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
