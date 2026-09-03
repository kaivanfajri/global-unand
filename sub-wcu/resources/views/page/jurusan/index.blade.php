@extends('template')

@section('title')
UNAND - Jurusan
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Master Data Jurusan </li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Master Data Jurusan</h6>
@endsection
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Jurusan</p>
              <a href="{{route('addjurusan') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th width="5%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                        <th width="15%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Nama Fakultas</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Nama Jurusan</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                        @foreach($jurusan as $i => $isi)
                        <tr>
                            <td class="co-name text-center"> {{$i+1}}</td>
                            <td class="text-center"> {{$isi->nama_fakultas}}</td>
                            <td class="text-center"> {{$isi->nama_jurusan}}</td>


                            <td align="center">
                            <a href="{{ route('updatejurusan',$isi->id)}}" ><i
                                class="fa fa-edit"></i> </a>

                                <a href="#" role="button" onclick="deletejurusan('{{$isi->id}}')" class="ico-item"><i class="fa fa-trash"></i></a>

                            </td>

                        </tr>
                        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                        function deletejurusan(id) {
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
                                url : 'deletejurusan/'+id,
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
