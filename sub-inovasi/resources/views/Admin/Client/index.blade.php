@extends('Admin.Layout.index')
@section('title', 'Client')
@section('content')

<div class="container-fluid py-4">
    <div class="row">
      {{-- card 1 --}}
      <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Title & Description</h6>
            </div>
            <div class="card-body pt-4 pb-2">

                    <form action="{{ route('updatecontent', $content->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label class="form-control-label">Title</label>
                                <input type="text" class="form-control" placeholder="Title" name="title" value="{{ $content->title }}">
                                    @error('title')
                                    <div class="invalid-feedback d-block">
                                    {{$message}}
                                    </div>
                                    @enderror
                              </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label class="form-control-label">Description</label>
                                <textarea name="deskripsi" id="" cols="30" rows="5" class="form-control" placeholder="Description">{{ $content->deskripsi }}</textarea>
                                    @error('deskripsi')
                                    <div class="invalid-feedback d-block">
                                    {{$message}}
                                    </div>
                                    @enderror
                              </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 align-items-start">
                            <input type="submit" class="btn btn-primary btn-sm submit" value="Update">
                          </div>
                    </form>
            </div>
        </div>
      </div>

      {{-- card 2 --}}
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <h6>Data @yield('title')
                <a class="btn btn-outline-primary btn-sm mb-0 float-end" href="{{ route('tambahclient') }}"><i class="fas fa-plus"></i> Tambah Data</a>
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
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php
                              $no = 1;
                          @endphp
                          @foreach ($clients as $data)
                          <tr class="text-xs font-weight-bold mb-0">
                            <td>{{ $no++ }}</td>
                            <td><a href="{{ $data->url }}" target="_blank"><img src="{{ asset('') }}assets/foto/{{ $data->logo }}" width="50px" height="50px"></a></td>
                            <td>
                                <a class="btn btn-link text-dark text-xs px-3" href="{{ route('editclient', $data->id) }}"><i class="fas fa-pencil-alt text-dark "></i></a>
                                <a class="btn btn-link text-danger text-xs px-3" onclick="return confirm('Apakah anda Yakin Hapus ?');" href="{{ route('deleteclient', $data->id) }}"><i class="far fa-trash-alt "></i></a>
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


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session("success") }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif
    </script>


@endsection
