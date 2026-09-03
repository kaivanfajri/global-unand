@extends('template')

@section('title')
UNAND - Fakultas
@endsection

@section('content')

@section('nav')
<li class="breadcrumb-item text-sm text-white active" aria-current="page">Master Data Fakultas </li>
</ol>
<h6 class="font-weight-bolder text-white mb-0">Master Data Fakultas</h6>
@endsection
<div class="container-fluid py-4">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header pb-0">
            <div class="d-flex align-items-center">
              <p class="mb-0">Data Fakultas</p>
              <a href="{{route('addfakultas') }}" class="btn btn-primary btn-sm ms-auto">Tambah</a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table align-items-center mb-0">
                    <thead>
                      <tr>
                        <th width="5%" class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">#</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Nama Fakultas</th>
                        <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10" style="text-align: center;">Aksi</th>
                      </tr>
                    </thead>
                   <tbody>
                        @foreach($fakultas as $i => $isi)
                        <tr>
                            <td class="co-name text-center"> {{$i+1}}</td>
                            <td class="text-center"> {{$isi->nama_fakultas}}</td>


                            <td align="center">
                            <a href="{{ route('updatefakultas',$isi->id)}}" ><i
                                class="fa fa-edit"></i> </a>

                                <a href="#" role="button" onclick="deletefakultas('{{$isi->id}}')" class="ico-item"><i class="fa fa-trash"></i></a>

                            </td>

                        </tr>
                        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                        function deletefakultas(id) {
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
                                url : 'deletefakultas/'+id,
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
