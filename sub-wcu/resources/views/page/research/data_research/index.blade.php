@extends('template')

@section('title')
UNAND Research & Result
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Master UNAND Research & Result </li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Master UNAND Research & Result </h6>
@endsection
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Research & Result</p>
              <a href="{{route('addresearch')}}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th width="10%"  class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                        <th width="25%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Tanggal</th>
                        <th width="25%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Peneliti</th>
                        <th width="25%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Nama Kategori</th>
                        <th width="55px" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Judul</th>
                        {{-- <th width="50%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Gambar</th> --}}
                        {{-- <th  class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Content</th> --}}
                        <th width="10%"  class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                      @foreach($research as $i => $data)
                          <tr>
                            <td class="co-name text-center"> {{$i+1}}</td>
                            <td class="text-center"> {{ date('d F Y', strtotime($data->tanggal)) }}</td>
                            <td class="text-center"> {{$data->author}}</td>
                            <td class="text-center"> {{$data->nama_kategori}}</td>
                            <td class="text-center"> {{$data->title}}</td>
                            {{-- <td align="center">

                            <img src="{{asset('/')}}gambar/research/{{$data->gambar}}" width="50%" >

                            </td> --}}
                            {{-- <td>{!!$data->content!!}</td> --}}
                            <td align="center">
                              <a href="{{ route('lihatresearch',$data->id)}}" class="btn btn-link text-success text-gradient px-1 mb-0"><i class="fa fa-eye me-2 " aria-hidden="true"></i></a>
                              <a href="{{ route('updateresearch',$data->id)}}" class="btn btn-link text-primary text-gradient px-1 mb-0"><i class="fa far fa-edit me-2 " aria-hidden="true"></i></a>
                              <a href="#" class="btn btn-link text-danger text-gradient px-1 mb-0 ico-item" role="button" onclick="deleteresearch('{{$data->id}}')"><i class="fa far fa-trash me-2 " aria-hidden="true"></i></a>
                            </td>
                          </tr>
                    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    function deleteresearch(id) {
                        Swal.fire({
                        title: 'Yakin Akan Dihapus?',
                        text: " ",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Delete'
                        }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                            url : 'deleteresearch/'+id,
                            type:'post',
                            data: {"_token": "{{ csrf_token() }}"},
                            dataType:'JSON',
                            success:function(res)
                            {
                                window.location.reload()
                            }
                            })

                        }
                        })
                    }

                    </script>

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
